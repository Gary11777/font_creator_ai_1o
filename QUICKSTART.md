# Quick Start Guide

## 🚀 Get Started in 3 Steps

### Step 1: Start the Server
```bash
php -S localhost:8000
```

### Step 2: Open Browser
Navigate to: **http://localhost:8000**

### Step 3: Start Creating!
- Click cells in the 8x8 grid to turn them black
- Click again to turn them white
- Your design is automatically saved to `output/output.txt`

## 📝 What You'll See

```
┌─────────────────────────────────────┐
│  Font Creator - 8x8 Pixel Editor    │
├─────────────────────────────────────┤
│                                     │
│  [Matrix Grid]  ╔═══════════╗      │
│                 ║ ▢ ▢ ▢ ▢   ║      │
│  [Buttons]      ║ ▢ ■ ■ ▢   ║      │
│  1  2  3        ║ ▢ ■ ■ ▢   ║      │
│  4  5  6        ║ ▢ ▢ ▢ ▢   ║      │
│  ...            ╚═══════════╝      │
│                                     │
│  [Result Box]                       │
│  00000000                           │
│  01100000                           │
│  01100000                           │
│  ...                                │
└─────────────────────────────────────┘
```

## 🎨 Example: Draw the Letter "A"

1. Click cells to form this pattern:

```
  ▢ ▢ ■ ■ ■ ■ ▢ ▢     00111100
  ▢ ■ ■ ▢ ▢ ■ ■ ▢     01100110
  ■ ■ ▢ ▢ ▢ ▢ ■ ■     11000011
  ■ ■ ■ ■ ■ ■ ■ ■     11111111
  ■ ■ ▢ ▢ ▢ ▢ ■ ■     11000011
  ■ ■ ▢ ▢ ▢ ▢ ■ ■     11000011
  ■ ■ ▢ ▢ ▢ ▢ ■ ■     11000011
  ▢ ▢ ▢ ▢ ▢ ▢ ▢ ▢     00000000
```

2. Check `output/output.txt` - it will contain the binary pattern!

## 💡 Tips

- **Hover** over cells to see a preview
- **Binary format**: 1 = black, 0 = white
- **Auto-save**: Every click saves immediately
- **Console**: Open browser DevTools (F12) to see debug info

## 🔧 Troubleshooting

**Server won't start?**
```bash
# Try a different port
php -S localhost:8080
```

**Can't see changes?**
```bash
# Hard refresh the browser
Ctrl + Shift + R (Windows/Linux)
Cmd + Shift + R (Mac)
```

**File not saving?**
- Check `output/` folder exists
- Verify folder is writable
- Check browser console (F12) for errors

## 📁 Where's My File?

Your design is saved here:
```
d:\Projects\font_creator_ai_1o\output\output.txt
```

## 🎯 Next Steps

- Read **README.md** for complete documentation
- Read **TESTING.md** for testing procedures
- Explore API endpoints in **api.php**
- Customize styles in **css/style.css**

## 🆘 Need Help?

Check the browser console (F12) for error messages or debugging info.

Happy font creating! 🎨
