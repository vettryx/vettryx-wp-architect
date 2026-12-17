# Orientações para architect

- Este módulo integra o `vettryx-wp-core` como submódulo. Não o instale isoladamente.
- Mantenha a compatibilidade com PHP 8.2+ e WordPress 6.4+.
- Antes de gravar dados de formulários, verifique permissões com `current_user_can()` e valide os nonces. Sanitize as entradas e aplique escape conforme o contexto de saída.
- Não use `plugin-update-checker` nem `api.vettryx.com.br`.
- Consulte `.github/workflows/ci.yml` para as verificações de CI. Valide o Markdown com `npx --yes markdownlint-cli2 "**/*.md"` seguindo `.markdownlint.json`.
