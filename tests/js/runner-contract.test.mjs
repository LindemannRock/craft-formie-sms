import assert from 'node:assert/strict';
import {spawnSync} from 'node:child_process';
import {copyFileSync, existsSync, mkdirSync, mkdtempSync, readFileSync, readdirSync, realpathSync, rmSync, writeFileSync} from 'node:fs';
import {tmpdir} from 'node:os';
import {dirname, join, resolve} from 'node:path';
import {fileURLToPath} from 'node:url';
import test from 'node:test';

const packageRoot = resolve(dirname(fileURLToPath(import.meta.url)), '../..');

function withOwnedRoot(run) {
    const root = mkdtempSync(join(tmpdir(), 'formie-sms-runner-test-'));
    try {
        run(root);
    } finally {
        rmSync(root, {recursive: true, force: true});
    }
}

function fakeCommand(root, name, body) {
    const bin = join(root, 'bin');
    mkdirSync(bin, {recursive: true});
    const path = join(bin, name);
    writeFileSync(path, `#!/usr/bin/env bash\n${body}\n`, {mode: 0o755});
    return path;
}

function invoke(script, root, extraEnv = {}, cwd = packageRoot) {
    return spawnSync('bash', [script], {
        cwd,
        env: {...process.env, BASH_ENV: '', PATH: `${join(root, 'bin')}:${process.env.PATH}`, ...extraEnv},
        encoding: 'utf8',
        timeout: 15000,
    });
}

function workspaceHook(root, {vendor = false, ddevMarker = true, packageDir = 'plugins/formie-sms'} = {}) {
    const workspace = join(root, 'workspace');
    const workspacePackage = join(workspace, packageDir);
    mkdirSync(join(workspacePackage, '.githooks'), {recursive: true});
    writeFileSync(join(workspace, 'bootstrap.php'), '<?php');
    if (vendor) {
        mkdirSync(join(workspace, 'vendor'));
    }
    if (ddevMarker) {
        mkdirSync(join(workspace, '.ddev'));
        writeFileSync(join(workspace, '.ddev/config.yaml'), 'name: workspace\n');
    }
    const hook = join(workspacePackage, '.githooks/pre-commit');
    copyFileSync(join(packageRoot, '.githooks/pre-commit'), hook);
    const logs = {composer: join(root, 'composer-args'), ddev: join(root, 'ddev-args'), ddevCwd: join(root, 'ddev-cwd')};
    fakeCommand(root, 'composer', 'printf "%s\\n" "$*" >> "$PROBE_COMPOSER_LOG"\nexit 0');
    const env = {PROBE_COMPOSER_LOG: logs.composer, PROBE_DDEV_LOG: logs.ddev, PROBE_DDEV_CWD: logs.ddevCwd};

    return {workspace: realpathSync(workspace), hook, logs, env};
}

for (const vendor of [true, false]) {
    test(`workspace hook ${vendor ? 'with' : 'without'} root vendor propagates DDEV failure without invoking host Composer`, () => withOwnedRoot((root) => {
        const {workspace, hook, logs, env} = workspaceHook(root, {vendor});
        fakeCommand(root, 'ddev', 'pwd -P > "$PROBE_DDEV_CWD"\nprintf "%s\\n" "$@" > "$PROBE_DDEV_LOG"\nexit 42');

        const result = invoke(hook, root, env, root);

        assert.equal(result.status, 42, result.stderr);
        assert.equal(readFileSync(logs.ddev, 'utf8'), 'exec\ncd plugins/formie-sms && composer ci\n');
        assert.equal(readFileSync(logs.ddevCwd, 'utf8').trim(), workspace);
        assert.equal(existsSync(logs.composer), false);
    }));
}

test('workspace hook refuses host fallback when DDEV is unavailable', () => withOwnedRoot((root) => {
    const {hook, logs, env} = workspaceHook(root);
    const hostPath = '/usr/bin:/bin';
    assert.equal(spawnSync('bash', ['-c', 'command -v ddev'], {env: {PATH: hostPath}}).status, 1, 'host test PATH must not provide DDEV');

    const result = invoke(hook, root, {...env, PATH: `${join(root, 'bin')}:${hostPath}`}, root);

    assert.equal(result.status, 127, result.stderr);
    assert.match(result.stderr, /DDEV is required/);
    assert.equal(existsSync(logs.composer), false);
}));

for (const [layout, options] of [
    ['without the DDEV marker', {vendor: true, ddevMarker: false}],
    ['outside the exact package path', {vendor: true, packageDir: 'plugins/formie-sms-copy'}],
]) {
    test(`hook ${layout} runs the standalone checks`, () => withOwnedRoot((root) => {
        const {hook, logs, env} = workspaceHook(root, options);
        fakeCommand(root, 'ddev', 'printf "%s\\n" "$@" > "$PROBE_DDEV_LOG"\nexit 42');

        const result = invoke(hook, root, env, root);

        assert.equal(result.status, 0, result.stderr);
        assert.equal(existsSync(logs.ddev), false);
        assert.deepEqual(readFileSync(logs.composer, 'utf8').trim().split('\n').map((call) => call.split(' ')[0]), ['check-platform-reqs', 'check-quality-platform', 'ci']);
    }));
}

test('Act wrapper propagates failure and requests exact runner cleanup', () => withOwnedRoot((root) => {
    const actLog = join(root, 'act-args');
    fakeCommand(root, 'act', 'printf "%s\\n" "$@" > "$PROBE_ACT_LOG"\nexit 37');

    const result = invoke(join(packageRoot, 'scripts/act-quality-gates'), root, {PROBE_ACT_LOG: actLog}, root);

    assert.equal(result.status, 37, result.stderr);
    const args = readFileSync(actLog, 'utf8').trim().split('\n');
    assert.deepEqual(args.slice(0, 6), ['push', '-W', '.github/workflows/ci.yml', '-j', 'quality-gates', '-P']);
    assert.equal(args.filter((arg) => arg === '--rm').length, 1);
}));

test('Act wrapper rejects a workflow without the package gate before starting Act', () => withOwnedRoot((root) => {
    const scripts = join(root, 'package/scripts');
    const workflowDir = join(root, 'package/.github/workflows');
    mkdirSync(scripts, {recursive: true});
    mkdirSync(workflowDir, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/act-quality-gates'), join(scripts, 'act-quality-gates'));
    const workflow = readFileSync(join(packageRoot, '.github/workflows/ci.yml'), 'utf8');
    writeFileSync(join(workflowDir, 'ci.yml'), workflow.replace('run: composer quality-gate', 'run: composer ci'));
    const actLog = join(root, 'act-args');
    fakeCommand(root, 'act', 'printf "%s\\n" "$@" > "$PROBE_ACT_LOG"\nexit 0');

    const result = invoke(join(scripts, 'act-quality-gates'), root, {PROBE_ACT_LOG: actLog}, root);

    assert.notEqual(result.status, 0);
    assert.match(result.stderr, /composer quality-gate exactly once/);
    assert.equal(existsSync(actLog), false);
}));

const trustCommand = 'run: git config --global --add safe.directory "$GITHUB_WORKSPACE"';

function runActWrapperWithWorkflow(root, transform) {
    const scripts = join(root, 'package/scripts');
    const workflowDir = join(root, 'package/.github/workflows');
    mkdirSync(scripts, {recursive: true});
    mkdirSync(workflowDir, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/act-quality-gates'), join(scripts, 'act-quality-gates'));
    const workflow = readFileSync(join(packageRoot, '.github/workflows/ci.yml'), 'utf8');
    const changed = transform(workflow);
    assert.notEqual(changed, workflow, 'workflow variant must differ from the package workflow');
    writeFileSync(join(workflowDir, 'ci.yml'), changed);
    const actLog = join(root, 'act-args');
    fakeCommand(root, 'act', 'printf "%s\\n" "$@" > "$PROBE_ACT_LOG"\nexit 0');

    const result = invoke(join(scripts, 'act-quality-gates'), root, {PROBE_ACT_LOG: actLog}, root);

    return {result, actStarted: existsSync(actLog)};
}

function trustStepIndent(workflow) {
    const line = workflow.split('\n').find((candidate) => candidate.includes(trustCommand));
    assert.ok(line, 'package workflow must contain the exact trust command');
    return line.slice(0, line.indexOf('run:'));
}

test('Act wrapper rejects duplicate exact-workspace trust before starting Act', () => withOwnedRoot((root) => {
    const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => {
        const indent = trustStepIndent(workflow);
        return workflow.replace(trustCommand, `${trustCommand}\n${indent.replace(/ {2}$/, '')}- name: Trust again\n${indent}${trustCommand}`);
    });

    assert.notEqual(result.status, 0);
    assert.match(result.stderr, /trust exactly \$GITHUB_WORKSPACE once/);
    assert.equal(actStarted, false);
}));

for (const [spelling, wildcard] of [['unquoted', '*'], ['single-quoted', "'*'"], ['double-quoted', '"*"']]) {
    test(`Act wrapper rejects ${spelling} wildcard Git trust before starting Act`, () => withOwnedRoot((root) => {
        const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => {
            const indent = trustStepIndent(workflow);
            return workflow.replace(trustCommand, `${trustCommand}\n${indent.replace(/ {2}$/, '')}- name: Trust everything\n${indent}run: git config --global --add safe.directory ${wildcard}`);
        });

        assert.notEqual(result.status, 0);
        assert.match(result.stderr, /Wildcard Git trust is not allowed/);
        assert.equal(actStarted, false);
    }));
}

test('Act wrapper reports missing exact-workspace trust before starting Act', () => withOwnedRoot((root) => {
    const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => workflow.replace(trustCommand, 'run: git --version'));

    assert.notEqual(result.status, 0);
    assert.match(result.stderr, /trust exactly \$GITHUB_WORKSPACE once/);
    assert.equal(actStarted, false);
}));

test('Act wrapper rejects a second non-wildcard Git trust before starting Act', () => withOwnedRoot((root) => {
    const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => {
        const indent = trustStepIndent(workflow);
        return workflow.replace(trustCommand, `${trustCommand}\n${indent.replace(/ {2}$/, '')}- name: Trust another path\n${indent}run: git config --global --add safe.directory /tmp/other`);
    });

    assert.notEqual(result.status, 0);
    assert.match(result.stderr, /one safe\.directory command/);
    assert.equal(actStarted, false);
}));

for (const [variant, transform] of [
    ['missing', (workflow) => workflow.replace(trustCommand, 'run: git --version')],
    ['duplicate', (workflow) => {
        const indent = trustStepIndent(workflow);
        return workflow.replace(trustCommand, `${trustCommand}\n${indent.replace(/ {2}$/, '')}- name: Trust again\n${indent}${trustCommand}`);
    }],
]) {
    test(`Act wrapper rejects ${variant} exact-workspace trust without a container marker`, () => withOwnedRoot((root) => {
        const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => {
            assert.match(workflow, /^[ ]*container:[^\n]*\n/m, 'package workflow must declare a container job');
            return transform(workflow.replace(/^[ ]*container:[^\n]*\n/m, ''));
        });

        assert.notEqual(result.status, 0);
        assert.match(result.stderr, /trust exactly \$GITHUB_WORKSPACE once/);
        assert.equal(actStarted, false);
    }));
}

test('Act wrapper rejects exact-workspace trust after the package gate', () => withOwnedRoot((root) => {
    const {result, actStarted} = runActWrapperWithWorkflow(root, (workflow) => {
        const indent = trustStepIndent(workflow);
        const withoutTrust = workflow.replace(trustCommand, 'run: git --version');
        return withoutTrust.replace(/(\n[ ]*run: composer quality-gate[^\n]*)/, `$1\n${indent.replace(/ {2}$/, '')}- name: Trust late\n${indent}${trustCommand}`);
    });

    assert.notEqual(result.status, 0);
    assert.match(result.stderr, /after checkout and before the gate/);
    assert.equal(actStarted, false);
}));

function listTree(dir, prefix = '') {
    return readdirSync(dir, {withFileTypes: true}).flatMap((entry) => {
        const path = join(prefix, entry.name);
        return entry.isDirectory() ? [path + '/', ...listTree(join(dir, entry.name), path)] : [path];
    }).sort();
}

function runStandaloneHook(root, failingStage = '') {
    // Nested so the hook's workspace probe (two levels up) lands inside the owned root.
    const standalonePackage = join(root, 'clones/standalone/formie-sms');
    mkdirSync(join(standalonePackage, '.githooks'), {recursive: true});
    const hook = join(standalonePackage, '.githooks/pre-commit');
    copyFileSync(join(packageRoot, '.githooks/pre-commit'), hook);
    const composerLog = join(root, 'composer-calls');
    const ddevLog = join(root, 'ddev-args');
    fakeCommand(root, 'composer', 'printf "%s\\n" "$*" >> "$PROBE_COMPOSER_LOG"\nif [[ "$1" == "$PROBE_FAIL_STAGE" ]]; then exit 53; fi\nexit 0');
    fakeCommand(root, 'ddev', 'printf "%s\\n" "$@" > "$PROBE_DDEV_LOG"\nexit 0');
    const before = listTree(standalonePackage);

    const result = invoke(hook, root, {
        PROBE_COMPOSER_LOG: composerLog,
        PROBE_DDEV_LOG: ddevLog,
        PROBE_FAIL_STAGE: failingStage,
    }, root);

    const calls = existsSync(composerLog) ? readFileSync(composerLog, 'utf8').trim().split('\n').map((call) => call.split(' ')[0]) : [];
    assert.equal(existsSync(ddevLog), false);
    assert.deepEqual(listTree(standalonePackage), before);

    return {result, calls};
}

test('standalone hook checks platform, then quality tools, then static analysis', () => withOwnedRoot((root) => {
    const {result, calls} = runStandaloneHook(root);

    assert.equal(result.status, 0, result.stderr);
    assert.deepEqual(calls, ['check-platform-reqs', 'check-quality-platform', 'ci']);
}));

for (const [stage, expectedCalls] of [
    ['check-platform-reqs', ['check-platform-reqs']],
    ['check-quality-platform', ['check-platform-reqs', 'check-quality-platform']],
    ['ci', ['check-platform-reqs', 'check-quality-platform', 'ci']],
]) {
    test(`standalone hook stops at a failed ${stage} stage and keeps its status`, () => withOwnedRoot((root) => {
        const {result, calls} = runStandaloneHook(root, stage);

        assert.equal(result.status, 53, result.stderr);
        assert.deepEqual(calls, expectedCalls);
    }));
}

test('failed CI project setup preserves its failure and removes only its new project', () => withOwnedRoot((root) => {
    const projectLog = join(root, 'project-path');
    const sibling = join(root, 'formie-sms-ci.unrelated');
    mkdirSync(sibling);
    writeFileSync(join(sibling, 'keep'), 'owner');
    fakeCommand(root, 'composer', 'if [[ "$1" == create-project ]]; then\n  mkdir -p "$3"\n  touch "$3/partial"\n  printf "%s" "$3" > "$PROBE_PROJECT_LOG"\n  exit 23\nfi\nexit 99');

    const result = invoke(join(packageRoot, 'scripts/prepare-ci-test-project'), root, {
        RUNNER_TEMP: root,
        GITHUB_ENV: join(root, 'github-env'),
        PROBE_PROJECT_LOG: projectLog,
    }, root);

    assert.equal(result.status, 23, result.stderr);
    assert.equal(existsSync(dirname(readFileSync(projectLog, 'utf8'))), false);
    assert.equal(readFileSync(join(sibling, 'keep'), 'utf8'), 'owner');
    assert.equal(existsSync(join(root, 'github-env')), false);
}));

test('CI project cleanup deletes the recorded directory and rejects another target', () => withOwnedRoot((root) => {
    const owned = join(root, 'formie-sms-ci.owned');
    const sibling = join(root, 'formie-sms-ci.other');
    mkdirSync(owned);
    mkdirSync(sibling);
    writeFileSync(join(sibling, 'keep'), 'owner');
    const script = join(packageRoot, 'scripts/cleanup-ci-test-project');

    const valid = invoke(script, root, {RUNNER_TEMP: root, FORMIE_SMS_CI_OWNED_PARENT: owned}, root);
    assert.equal(valid.status, 0, valid.stderr);
    assert.equal(existsSync(owned), false);
    assert.equal(readFileSync(join(sibling, 'keep'), 'utf8'), 'owner');

    const invalid = invoke(script, root, {RUNNER_TEMP: root, FORMIE_SMS_CI_OWNED_PARENT: join(root, 'unrelated')}, root);
    assert.equal(invalid.status, 1);
    assert.match(invalid.stderr, /Refusing to remove unexpected CI project path/);
    assert.equal(readFileSync(join(sibling, 'keep'), 'utf8'), 'owner');
}));

test('audit runner cleans its exact directory and propagates Composer failure', () => withOwnedRoot((root) => {
    const scripts = join(root, 'package/scripts');
    mkdirSync(scripts, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/check-audit'), join(scripts, 'check-audit'));
    copyFileSync(join(packageRoot, 'composer.json'), join(root, 'package/composer.json'));
    const auditLog = join(root, 'audit-path');
    const sibling = join(root, 'owner-data');
    mkdirSync(sibling);
    writeFileSync(join(sibling, 'keep'), 'owner');
    fakeCommand(root, 'composer', 'printf "%s" "$PWD" > "$PROBE_AUDIT_LOG"\ntouch owned-partial\nexit 29');

    const result = invoke(join(scripts, 'check-audit'), root, {
        TMPDIR: root,
        PROBE_AUDIT_LOG: auditLog,
    }, root);

    assert.equal(result.status, 29, result.stderr);
    assert.equal(existsSync(readFileSync(auditLog, 'utf8')), false);
    assert.equal(readdirSync(root).filter((name) => name.startsWith('formie-sms-audit.')).length, 0);
    assert.equal(readFileSync(join(sibling, 'keep'), 'utf8'), 'owner');
}));

test('audit runner reports cleanup failure without replacing the Composer failure', () => withOwnedRoot((root) => {
    const scripts = join(root, 'package/scripts');
    mkdirSync(scripts, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/check-audit'), join(scripts, 'check-audit'));
    copyFileSync(join(packageRoot, 'composer.json'), join(root, 'package/composer.json'));
    fakeCommand(root, 'composer', 'exit 29');
    fakeCommand(root, 'rm', 'exit 41');

    const result = invoke(join(scripts, 'check-audit'), root, {TMPDIR: root}, root);

    assert.equal(result.status, 29, result.stderr);
    assert.match(result.stderr, /Failed to remove owned audit directory/);
    assert.equal(readdirSync(root).filter((name) => name.startsWith('formie-sms-audit.')).length, 1);
}));

test('audit runner removes its project after success', () => withOwnedRoot((root) => {
    const scripts = join(root, 'package/scripts');
    mkdirSync(scripts, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/check-audit'), join(scripts, 'check-audit'));
    copyFileSync(join(packageRoot, 'composer.json'), join(root, 'package/composer.json'));
    fakeCommand(root, 'composer', 'exit 0');

    const result = invoke(join(scripts, 'check-audit'), root, {TMPDIR: root}, root);

    assert.equal(result.status, 0, result.stderr);
    assert.equal(readdirSync(root).filter((name) => name.startsWith('formie-sms-audit.')).length, 0);
}));

test('audit runner fails when cleanup alone fails', () => withOwnedRoot((root) => {
    const scripts = join(root, 'package/scripts');
    mkdirSync(scripts, {recursive: true});
    copyFileSync(join(packageRoot, 'scripts/check-audit'), join(scripts, 'check-audit'));
    copyFileSync(join(packageRoot, 'composer.json'), join(root, 'package/composer.json'));
    fakeCommand(root, 'composer', 'exit 0');
    fakeCommand(root, 'rm', 'exit 41');

    const result = invoke(join(scripts, 'check-audit'), root, {TMPDIR: root}, root);

    assert.equal(result.status, 1, result.stderr);
    assert.match(result.stderr, /Failed to remove owned audit directory/);
    assert.equal(readdirSync(root).filter((name) => name.startsWith('formie-sms-audit.')).length, 1);
}));
