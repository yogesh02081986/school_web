# School Website (PHP)

## Preview support
This repository includes `index.html` so basic preview tools can render the project even when PHP execution is not available.

## Run full PHP site locally
```bash
php -S 0.0.0.0:8000 -t .
```
Then open:
- `http://127.0.0.1:8000/index.php` (dynamic PHP homepage)
- `http://127.0.0.1:8000/index.html` (static preview fallback)
