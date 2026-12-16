import sys
import numpy as np
from PIL import Image, ImageEnhance, ImageOps, ImageFilter

web = sys.argv[1]
out = sys.argv[2]
prova = sys.argv[3]

def correggi(im, wb, luce, contrasto, colore):
    a = np.asarray(im).astype(np.float32)
    medie = a.reshape(-1, 3).mean(0)
    grigio = medie.mean()
    fattori = 1 + wb * (grigio / medie - 1)          # bilanciamento del bianco (mondo grigio, parziale)
    a = np.clip(a * fattori, 0, 255).astype(np.uint8)
    im = Image.fromarray(a)
    im = ImageOps.autocontrast(im, cutoff=0.6)
    im = ImageEnhance.Brightness(im).enhance(luce)
    im = ImageEnhance.Contrast(im).enhance(contrasto)
    im = ImageEnhance.Color(im).enhance(colore)
    return im

W, H = 1000, 1300
f = Image.open(f'{web}/abbadia-sede-fanello.webp').convert('RGB')
f = f.crop((16, 16, f.width - 22, f.height - 8))       # via gli angoli bianchi della brochure
a = Image.open(f'{web}/abbadia-apertura.webp').convert('RGB')

f = correggi(f, 0.55, 1.10, 1.14, 1.06)
a = correggi(a, 0.40, 1.02, 1.12, 1.08)

f = f.resize((W, round(f.height * W / f.width)), Image.LANCZOS)
a = a.resize((W, round(a.height * W / a.width)), Image.LANCZOS)
nitido = ImageFilter.UnsharpMask(radius=1.8, percent=70, threshold=2)
f, a = f.filter(nitido), a.filter(nitido)

tela = Image.new('RGB', (W, H))
tela.paste(f, (0, 0))
sotto = Image.new('RGB', (W, H))
sotto.paste(a, (0, H - a.height))

# cucitura in diagonale, morbida: Fanello scende di più a sinistra
x = np.arange(W)[None, :]
y = np.arange(H)[:, None]
cucitura = 650 - 80 * x / W
t = np.clip((y - (cucitura - 95)) / 190, 0, 1)
t = t * t * (3 - 2 * t)
maschera = Image.fromarray((t * 255).astype(np.uint8))
print('Fanello alto', f.height, '· Arcone parte da', H - a.height)
tela = Image.composite(sotto, tela, maschera)

tela.save(out, 'WEBP', quality=86, method=6)
p = tela.copy(); p.thumbnail((500, 650)); p.save(prova, quality=82)
print(tela.size)
