from pathlib import Path

from PIL import Image, ImageDraw


ROOT = Path(__file__).resolve().parent / "rendered"


def make_sheet(folder: Path) -> None:
    images = sorted(folder.glob("*.png"))
    if not images:
        return
    width = 520
    thumb_h = 735
    gap = 24
    label_h = 34
    cols = 3
    rows = (len(images) + cols - 1) // cols
    sheet = Image.new("RGB", (cols * width + (cols + 1) * gap, rows * (thumb_h + label_h) + (rows + 1) * gap), "#313b3d")
    draw = ImageDraw.Draw(sheet)
    for index, path in enumerate(images):
        with Image.open(path) as source:
            image = source.convert("RGB")
            image.thumbnail((width, thumb_h))
            col = index % cols
            row = index // cols
            x = gap + col * (width + gap) + (width - image.width) // 2
            y = gap + row * (thumb_h + label_h + gap)
            sheet.paste(image, (x, y))
            draw.text((gap + col * (width + gap), y + thumb_h + 8), path.name, fill="white")
    sheet.save(ROOT / f"{folder.name}_contact.png", quality=92)


for candidate in sorted(ROOT.iterdir()):
    if candidate.is_dir():
        make_sheet(candidate)
