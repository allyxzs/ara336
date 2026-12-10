PHP ?= php

test: build
	$(PHP) tests/test_ara336.php

build:
	@for f in src/main.php src/ara336/*.php tests/test_ara336.php tools/gerar_svg.php; do $(PHP) -l $$f > /dev/null || exit 1; done
	@echo "build OK: todos os arquivos .php passam no lint"

demo: build
	./bin/ara336 demo

version: build
	./bin/ara336 --version

assets: build
	$(PHP) tools/gerar_svg.php
	python3 tools/make_gifs.py

clean:
	rm -f __pycache__/*.pyc
	rmdir __pycache__ 2>/dev/null || true

.PHONY: test build demo version assets clean
