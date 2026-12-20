FULL AI GENERATED PLATFORM at the moment

Use with extreme caution and at own risk

Available in Polish and English (PL / EN switcher in the top bar).

[Polski](README.md) | **English**

# PHPQuest

Interactive PHP academy in the browser: **50 lessons, 10 modules, a real code editor and tests that check your solution immediately**. No videos, no account and no external dependencies — everything runs locally on PHP.

## Languages (PL / EN)

- The **PL | EN** switcher in the top bar changes the interface and lesson content without reloading the page.
- The selected language is saved in `localStorage` under `phpquest-lang`; you can also force it with the `?lang=en` or `?lang=pl` query parameter.
- Polish and English content sets (50 lessons, 10 modules) are loaded from `content/modules/` and `content/modules/en/` respectively; the backend switches language with the `lang` parameter in API calls (`bootstrap`, `run`, `playground`, `solution`, `health`).
- Progress, achievements and settings (`phpquest:v1`) are shared between both languages.
- The English version covers all lessons, exercises, hints, test messages and the interface.

## What's inside

- **A path from zero to architecture** — syntax, types, arrays, functions, modern PHP, HTTP, sessions, OOP, errors, dates, regular expressions, PDO/MySQL, testing, security and architectural patterns.
- **Real code execution** — every test runs on the server side in an isolated PHP process.
- **Tests instead of rough judging** — checks for output, types, exceptions, syntax and specific code fragments.
- **Progress in the browser** — XP, levels, streaks, statistics, achievements and manually saved solutions (`localStorage`).
- **Playground** — free-form PHP experiments and ready-made examples.
- **Dark and light mode**, `Ctrl+K` search, keyboard shortcuts and full mobile support.
- **Zero CDN** — CodeMirror, fonts and the whole interface are served locally.

## Requirements

- **PHP 8.4+** (CLI) with extensions: `mbstring`, `pdo_sqlite`, `sqlite3`, `openssl`, `fileinfo`.
- Windows, macOS or Linux. No Composer or Node.js required.

Check the environment:

```powershell
php -v
php -m
```

## Running

In the `phpquest` directory:

```powershell
# PowerShell
.\start.ps1
```

```bat
:: cmd.exe
start.bat
```

The server starts at **http://127.0.0.1:8123**. To pick a different port:

```powershell
.\start.ps1 -Port 9000
```

```bat
start.bat 9000
```

Manually (without the scripts):

```powershell
php -S 127.0.0.1:8123 -t public
```

> Open the app via `http://127.0.0.1:8123/`, not through `file://`. Exercises require the server-side API.

## How it works

```
phpquest/
├── app/                 application logic (no framework)
│   ├── bootstrap.php    paths, autoloader, configuration
│   ├── Curriculum.php   loading and ordering content
│   ├── ExerciseRunner.php  running declarative tests
│   ├── Sandbox.php      PHP process isolation (php.ini, open_basedir)
│   └── harness/         helper code executed inside the sandbox
├── content/
│   ├── curriculum.php   learning path manifest
│   └── modules/         10 modules with 50 lessons
├── public/
│   ├── index.php        SPA shell
│   ├── api.php          JSON endpoints
│   └── assets/          CSS, JS (ES modules), CodeMirror, fonts
├── scripts/
│   └── validate.php     validates the whole curriculum
└── storage/             logs and temporary run files
```

- **Backend** is plain PHP: no dependencies, a simple autoloader and four API endpoints (`bootstrap`, `run`, `playground`, `solution`).
- **Frontend** is vanilla ES modules: hash routing, views, the CodeMirror editor and a custom component system.
- **Progress** is stored only locally in the browser. The server does not store any user data.

### API

| Endpoint | Description |
| --- | --- |
| `GET api.php?action=bootstrap` | modules, lessons, statistics and achievement definitions (no solutions) |
| `POST api.php?action=run` | run lesson tests for the submitted code |
| `POST api.php?action=playground` | free-form script execution |
| `POST api.php?action=solution` | reference solution after completing a lesson |
| `GET api.php?action=health` | environment diagnostics |

## Sandbox

User code is not executed in the server process. Each run gets a separate PHP process with:

- a private `php.ini` and a **128 MB** memory limit,
- a **3 s** time limit (plus a hard process timeout),
- `open_basedir` restricted to the run directory,
- network and process functions disabled (`exec`, `curl`, `fsockopen`, `mail`, etc.),
- limits on code size and captured output.

This is enough for safe learning on your own computer, but **do not treat it as a sandbox for publicly hosting untrusted users**. For production deployment use a container or a virtual machine with additional restrictions.

## Adding content

Lessons are plain PHP files returning arrays. To add a new module, put it in `content/modules/` and add its identifier to `content/curriculum.php`. Each lesson contains objectives, theory content, an exercise, starter code, hints, a solution and tests (`call`, `output` or `source`).

After changes, run the validator:

```powershell
php scripts/validate.php
```

A successful run ends with the summary `50 OK, 0 FAIL`. The validator checks module structure, ID uniqueness, required fields, test correctness and whether reference solutions actually pass.

## Keyboard shortcuts

| Shortcut | Action |
| --- | --- |
| `Ctrl+K` / `Cmd+K` | lesson and module search |
| `Ctrl+Enter` / `Cmd+Enter` | run tests in a lesson or the playground |
| `Ctrl+Shift+L` | toggle theme |
| `Esc` | close a modal or the search |

## License and notes

Educational project. You can freely develop the lesson content and application code for your own needs. Progress kept in `localStorage` disappears after clearing site data — you can export it to a JSON file in Settings and import it on another device.
