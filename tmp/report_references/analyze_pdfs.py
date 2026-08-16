import json
import re
import sys
from pathlib import Path

import pdfplumber


HEADING_TERMS = (
    "الفصل", "المقدمة", "مقدمة", "فهرس", "المحتويات", "الملخص",
    "المشكلة", "الأهداف", "الهدف", "الدراسات", "السابقة", "التحليل",
    "التصميم", "التطوير", "التنفيذ", "الاختبار", "النتائج", "التوصيات",
    "الخاتمة", "المراجع", "منهجية", "requirements", "analysis", "design",
    "implementation", "testing", "conclusion", "references", "chapter",
)


def normalize(text: str) -> str:
    text = text.replace("\u200f", " ").replace("\u200e", " ")
    text = re.sub(r"[ \t]+", " ", text)
    text = re.sub(r"\n{3,}", "\n\n", text)
    return text.strip()


def analyze(path: Path, compact_mode: bool = False) -> dict:
    pages = []
    heading_hits = []
    with pdfplumber.open(path) as pdf:
        for page_number, page in enumerate(pdf.pages, start=1):
            text = normalize(page.extract_text() or "")
            lines = [line.strip() for line in text.splitlines() if line.strip()]
            candidates = []
            for line in lines:
                compact = re.sub(r"\s+", " ", line)
                lower = compact.lower()
                if len(compact) <= 140 and any(term in lower for term in HEADING_TERMS):
                    candidates.append(compact)
            if candidates:
                heading_hits.append({"page": page_number, "lines": candidates[:8]})
            pages.append({
                "page": page_number,
                "characters": len(text),
                "preview": text[:500],
            })
        metadata = pdf.metadata or {}
    nonempty = [page for page in pages if page["characters"] > 20]
    result = {
        "file": path.name,
        "page_count": len(pages),
        "text_pages": len(nonempty),
        "metadata": {str(key): str(value) for key, value in metadata.items()},
        "opening_pages": pages[:5],
        "heading_hits": heading_hits[:70],
        "closing_pages": pages[-3:],
    }
    if compact_mode:
        result["opening_pages"] = pages[:4]
        result["heading_hits"] = heading_hits[:35]
        result["closing_pages"] = pages[-2:]
    return result


def main() -> None:
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8")
    compact_mode = "--compact" in sys.argv[1:]
    paths = [Path(item) for item in sys.argv[1:] if item != "--compact"]
    print(json.dumps([analyze(path, compact_mode) for path in paths], ensure_ascii=False, indent=2))


if __name__ == "__main__":
    main()
