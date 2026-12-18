.DEFAULT_GOAL := verify
.PHONY: install test lint check verify

install:
	composer install --no-interaction --prefer-dist

test:
	composer test

lint:
	composer cs

check:
	composer check

verify: install
	composer audit --locked
	$(MAKE) check
