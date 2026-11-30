"""Local preview server with support for the site's extensionless page URLs."""

from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from urllib.parse import urlsplit


class SiteHandler(SimpleHTTPRequestHandler):
    def translate_path(self, path: str) -> str:
        translated = Path(super().translate_path(path))
        request_path = urlsplit(path).path
        if not translated.exists() and not Path(request_path).suffix:
            html_page = Path(str(translated) + ".html")
            if html_page.is_file():
                return str(html_page)
        return str(translated)


if __name__ == "__main__":
    print("Serving this site at http://127.0.0.1:8000")
    ThreadingHTTPServer(("127.0.0.1", 8000), SiteHandler).serve_forever()
