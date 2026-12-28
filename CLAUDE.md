@AGENTS.md

## Только для Claude

- Claude: вопросы с вариантами ответа - инструментом AskUserQuestion.
- Claude: просмотр изменений в kit:step-done - панель изменений приложения (mcp__ccd_view__show_pane, diff_scope: uncommitted); без приложения (терминал) - `git diff --stat` и список новых файлов в чате.
- Claude: сессия этапа в kit:stage - start_session в той же папке (use_worktree: false, context: fresh).
- Claude: проверка страницы на сервере - одним пакетным вызовом браузера (browser_batch: открыть, снимок на десктопе, мобильная ширина, перезагрузка, снимок; снимки уменьшенные).
