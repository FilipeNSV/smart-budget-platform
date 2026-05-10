#!/bin/bash
# ------------------------------------------------------------
# Script: organize_project.sh
# Autor: Filipe Vieira
# Descrição:
#   Este script padroniza o código do projeto, limpa o cache,
#   recompila as otimizações e atualiza as anotações automáticas
#   (PHPDoc) das Models para melhor autocompletar na IDE.
# ------------------------------------------------------------

# Interrompe a execução se algum comando falhar
set -e

echo ""
echo "🚀 Iniciando processo completo de formatação e atualização..."
echo "------------------------------------------------------------"

# ------------------------------------------------------------
# 1️⃣ Limpeza e otimização inicial
# ------------------------------------------------------------
# Limpa caches de configuração, rotas, views e autoload
# e recompila as otimizações do Laravel e Composer.
echo "🧼 Limpando cache e recompilando autoload..."
php artisan optimize:clear
composer dump-autoload
php artisan optimize

# ------------------------------------------------------------
# 2️⃣ Corrige automaticamente o estilo de código
# ------------------------------------------------------------
# Usa o Laravel Pint para padronizar o código conforme PSR-12
# e convenções oficiais do Laravel.
echo "🧹 Formatando código com Laravel Pint..."
composer fix-style

# ------------------------------------------------------------
# 3️⃣ Gera anotações (@property, @method, etc.) nas Models
# ------------------------------------------------------------
# Atualiza os comentários PHPDoc diretamente nos arquivos
# de model, garantindo melhor autocompletar no VS Code e IDEs.
echo "🧠 Gerando anotações das Models..."
php artisan ide-helper:models -W

# ------------------------------------------------------------
# 4️⃣ Atualiza o arquivo de metadados global (_ide_helper.php)
# ------------------------------------------------------------
# Gera o arquivo auxiliar para aprimorar o autocompletar geral.
echo "📘 Atualizando metadados IDE Helper..."
php artisan ide-helper:meta

# ------------------------------------------------------------
# 5️⃣ Reotimiza o framework após alterações
# ------------------------------------------------------------
# Recria os caches de config, rotas e eventos após a geração
# dos helpers, garantindo performance.
echo "⚙️ Recriando caches do Laravel..."
php artisan optimize
php artisan optimize:clear

echo ""
echo "✅ Processo finalizado com sucesso!"
echo "------------------------------------------------------------"
