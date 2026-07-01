from pathlib import Path
import re

root = Path('app/Views')
files = sorted(root.rglob('*.php'))
updated = []

for path in files:
    text = path.read_text(encoding='utf-8')
    original = text
    lowered = text.lower()

    # Add top comment
    if '<!-- esta view' not in lowered and '<!-- esta página' not in lowered and '<!-- esta pagina' not in lowered:
        stripped = text.lstrip()
        if stripped.startswith('<!doctype html>'):
            text = '<!-- Esta view define o layout ou o conteúdo principal da página. -->\n' + text
        elif stripped.startswith('<?= $this->extend'):
            text = '<!-- Esta página estende um template e define o conteúdo a ser exibido. -->\n' + text

    # Add style comment
    if '<style>' in text and 'estilos personalizados' not in lowered:
        text = text.replace('<style>', '<!-- estilos personalizados para esta página -->\n<style>', 1)

    # Add renderSection comment for templates
    if "rendersection('conteudo')" in lowered and 'aqui o conteúdo principal é inserido pelo template' not in lowered:
        text = re.sub(r'(<?=\s*\$this->renderSection\(\'conteudo\'\)\s*?>)', '<!-- aqui o conteúdo principal é inserido pelo template -->\n\1', text, count=1)

    # Add section conteudo comment for page views
    if "section('conteudo')" in text and 'início da seção de conteúdo principal desta página' not in lowered:
        text = re.sub(r'(<?=\s*\$this->section\(\'conteudo\'\)\s*?>)', '<!-- início da seção de conteúdo principal desta página -->\n\1', text, count=1)

    # Form comment
    if '<form' in text and 'formulário html usado para enviar dados' not in lowered:
        text = re.sub(r'(<form[^>]*>)', '<!-- formulário HTML usado para enviar dados ao servidor -->\n\1', text, count=1)

    # Bootstrap script comment
    if 'bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js' in text and 'script do bootstrap' not in lowered:
        text = re.sub(r'(\n)(\s*<script[^>]*bootstrap@5\.3\.3/dist/js/bootstrap\.bundle\.min\.js[^>]*></script>)', '\1<!-- import do JavaScript do Bootstrap para ativar componentes interativos -->\n\2', text, count=1)

    if text != original:
        path.write_text(text, encoding='utf-8')
        updated.append(str(path))

print('Updated files:')
for p in updated:
    print(p)
print(f'Total updated: {len(updated)}')
