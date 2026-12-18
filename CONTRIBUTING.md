# Contributing

Thanks for taking the time to contribute! This document describes how to propose
changes to this package.

## Requirements

- PHP 8.4.1 or later and PHPUnit 13.
- [Composer](https://getcomposer.org/).

## Getting started

```bash
git clone https://github.com/k2gl/phpunit-fluent-assertions.git
cd phpunit-fluent-assertions
composer install
```

With `make` installed, `make verify` installs dependencies, checks them for
known vulnerabilities, and runs the full check suite from a fresh clone.

## Running the checks

A single command runs the full gate — tests, static analysis, and code style:

```bash
composer check
```

You can also run each step on its own:

```bash
composer test      # PHPUnit
composer phpstan   # static analysis
composer cs        # code-style check (dry run)
composer cs-fix    # apply code-style fixes
```

Please make sure `composer check` passes before opening a pull request. CI runs the
same checks on PHP 8.4 and 8.5.


Use the package's `vendor/bin/pint` and `pint.json` in editor integrations. The
configuration selects PSR-12 with the project's own rules. Pass its absolute path
when running Pint from a parent workspace.

The PHP 8.5 CI job also scans the source tree with Semgrep's PHP security
rules. Findings and scan errors fail the job. The scanner image is pinned by
its digest, and the PHP rules are retrieved from the Semgrep Registry at run time.

## Coding standards

- Follow the existing code style; run `composer cs-fix` to format your changes.
- Keep changes focused, and add tests for new behavior and bug fixes.
- To check PHP files before committing, install the optional
  [pre-commit](https://pre-commit.com/) hook with `pre-commit install` after
  installing Composer dependencies.

## Submitting changes

1. Create a branch off `main`.
2. Make your change with tests, and keep `composer check` green.
3. Write clear commit messages ([Conventional Commits](https://www.conventionalcommits.org/)
   are appreciated).
4. Update `CHANGELOG.md` for user-facing changes.
5. Open a pull request and fill in the template: describe what changes and why, and
   link any related issue.

## Reporting bugs and requesting features

Use the issue templates (Bug report / Feature request). For security issues, please
follow the [security policy](SECURITY.md) rather than opening a public issue.
