# Font Creator - 8x8 Pixel Editor

A web-based font editor that allows users to design 8x8 pixel characters using a visual matrix interface.

## Features

- **Interactive 8x8 Matrix Editor**: Click cells to toggle them between black (1) and white (0)
- **Real-time Visual Feedback**: Hover effects and smooth transitions
- **Automatic File Generation**: Creates `output.txt` with binary representation
- **AJAX Communication**: Seamless server-side saving without page reloads
- **Object-Oriented PHP Backend**: Clean, maintainable code structure
- **API Endpoints**: RESTful API for matrix operations

## Project Structure

```
font_creator_ai_1o/
├── class/
│   ├── Template.class.php      # Template engine
│   ├── Matrix.class.php         # Matrix data handler
│   └── FileWriter.class.php     # File operations
├── css/
│   └── style.css               # Application styling
├── js/
│   └── matrix.js               # Frontend matrix editor
├── templates/
│   └── main.tpl                # Main HTML template
├── output/                      # Generated matrix files
├── images/                      # Application images
├── db/                          # Menu configuration
├── index.php                    # Main entry point
├── api.php                      # API endpoint
└── README.md                    # This file
```

## Requirements

- **PHP**: 8.4 or higher
- **PHP-FPM**: FastCGI Process Manager
- **Web Server**: PHP built-in server (development) or Apache/Nginx (production)
- **Browser**: Modern browser with JavaScript enabled

## Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/Gary11777/font_creator_ai_1o.git
   cd font_creator_ai_1o
   ```

2. **Ensure output directory is writable**:
   ```bash
   chmod 755 output/
   ```

3. **Start PHP development server**:
   ```bash
   php -S localhost:8000
   ```

4. **Open browser**:
   Navigate to `http://localhost:8000`

## Usage

### Creating a Character

1. **Click cells** in the 8x8 matrix to toggle them on (black) or off (white)
2. **Visual feedback**: Selected cells turn black, hover shows gray
3. **Automatic save**: Matrix data is automatically saved to `output/output.txt`
4. **View output**: The binary representation appears in the result box below the matrix

### Output Format

The `output.txt` file contains 8 lines with 8 characters each:
- `1` = Black/selected cell
- `0` = White/unselected cell

**Example** (letter "A"):
```
00111100
01100110
11000011
11111111
11000011
11000011
11000011
00000000
```

## API Endpoints

### Save Matrix
```http
POST /api.php
Content-Type: application/json

{
  "action": "save_matrix",
  "matrix": [[0,1,0,...], [...], ...],
  "filename": "output.txt"  // optional
}
```

### Load Matrix
```http
POST /api.php
Content-Type: application/json

{
  "action": "load_matrix",
  "filename": "output.txt"  // optional
}
```

### List Files
```http
POST /api.php
Content-Type: application/json

{
  "action": "list_files"
}
```

### Delete File
```http
POST /api.php
Content-Type: application/json

{
  "action": "delete_file",
  "filename": "output.txt"
}
```

## Architecture

### Frontend (JavaScript)
- **MatrixEditor class**: Handles all matrix interactions
- **Event listeners**: Click events on table cells
- **AJAX communication**: Fetch API for server requests
- **State management**: Internal 8x8 array representation

### Backend (PHP)
- **Matrix class**: Validates and manipulates matrix data
- **FileWriter class**: Handles all file operations
- **API endpoint**: Processes AJAX requests
- **Template engine**: Renders HTML pages

### Design Patterns
- **Object-Oriented Programming**: All PHP code uses OOP principles
- **Separation of Concerns**: Clear separation between logic, presentation, and data
- **MVC-like Structure**: Template, logic, and data layers
- **Error Handling**: Comprehensive try-catch blocks and validation

## Development

### Adding New Features

1. **New Matrix Operations**: Extend the `Matrix` class
2. **New File Operations**: Extend the `FileWriter` class
3. **New API Endpoints**: Add cases to `api.php` switch statement
4. **Frontend Features**: Extend the `MatrixEditor` class

### Testing

Access the browser console to test:
```javascript
// Reset matrix
window.matrixEditor.reset();

// Access matrix data
console.log(window.matrixEditor.matrix);
```

## Error Handling

- **File permissions**: Automatic directory creation with proper permissions
- **Invalid data**: Matrix validation prevents corrupt data
- **Network errors**: AJAX error handling with console logging
- **PHP exceptions**: Comprehensive exception handling in all classes

## Browser Compatibility

- Chrome/Edge: ✓ Full support
- Firefox: ✓ Full support
- Safari: ✓ Full support
- IE11: ✗ Not supported (uses ES6 features)

## Future Enhancements

- [ ] Multiple character slots (use left menu buttons)
- [ ] Save multiple characters with labels
- [ ] Reset button in UI
- [ ] Export/download functionality
- [ ] Undo/redo functionality
- [ ] Character preview at different sizes
- [ ] Import existing characters
- [ ] Keyboard shortcuts
- [ ] Touch device support
- [ ] Unit tests for PHP classes
- [ ] Frontend tests

## License

This project is licensed under the MIT License.

## Author

Gary11777

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
