
from PIL import Image

SOURCE = "public/images/fdtnexa-logo.png"
OUTPUT_DIR = "public/images"

# PWA icon background
BACKGROUND = (11, 18, 32, 255)

# Open original logo and preserve transparency
logo = Image.open(SOURCE).convert("RGBA")

for size in (192, 512):
    # Keep 80% of the icon area free for safe spacing
    max_size = int(size * 0.80)

    logo_copy = logo.copy()
    logo_copy.thumbnail((max_size, max_size), Image.Resampling.LANCZOS)

    # Create square background
    canvas = Image.new("RGBA", (size, size), BACKGROUND)

    # Center logo without stretching
    x = (size - logo_copy.width) // 2
    y = (size - logo_copy.height) // 2

    canvas.alpha_composite(logo_copy, (x, y))

    output = f"{OUTPUT_DIR}/fdtnexa-pwa-{size}.png"
    canvas.convert("RGB").save(output, "PNG", optimize=True)

    print(f"Created: {output} ({size}x{size})")

print("PWA icons created successfully!")
