# Testing Guide for Font Creator

## Quick Start Testing

### 1. Start the Application

```bash
cd d:\Projects\font_creator_ai_1o
php -S localhost:8000
```

Open your browser to: `http://localhost:8000`

### 2. Visual Verification

**Expected UI Elements:**
- ✓ Header with logo and menu
- ✓ 8x8 matrix grid (white cells with gray borders)
- ✓ Left sidebar with numbered buttons (1-15)
- ✓ "Character editor: width=8 height=8" label above matrix
- ✓ Result code box below the matrix

### 3. Functionality Tests

#### Test 1: Single Cell Toggle
1. Click any cell in the matrix
2. **Expected**: Cell turns black
3. **Expected**: Result box shows 8 lines of 0s and 1s
4. **Expected**: Browser console shows "Matrix saved successfully"
5. Click the same cell again
6. **Expected**: Cell turns white
7. **Expected**: Result box updates

#### Test 2: Multiple Cells
1. Click cells to create a pattern (e.g., diagonal line)
2. **Expected**: All clicked cells turn black
3. **Expected**: Result box updates in real-time
4. **Expected**: No errors in browser console

#### Test 3: Hover Effect
1. Hover over any cell
2. **Expected**: Cell shows gray background (#e0e0e0)
3. Move mouse away
4. **Expected**: Cell returns to original color

#### Test 4: File Generation
1. Click several cells to create a pattern
2. Check `output/output.txt` file
3. **Expected**: File exists
4. **Expected**: File contains 8 lines
5. **Expected**: Each line has 8 characters (0 or 1)
6. **Expected**: Pattern matches clicked cells

### 4. Backend API Tests

#### Test via Browser Console:

```javascript
// Test save_matrix
fetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        action: 'save_matrix',
        matrix: [
            [0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0],
            [0,0,0,0,0,0,0,0]
        ]
    })
}).then(r => r.json()).then(console.log);

// Test list_files
fetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'list_files' })
}).then(r => r.json()).then(console.log);
```

### 5. Error Handling Tests

#### Test Invalid Matrix Data:
```javascript
fetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        action: 'save_matrix',
        matrix: [[1,2,3]]  // Invalid: not 8x8, has value 2
    })
}).then(r => r.json()).then(console.log);
// Expected: error message about invalid matrix data
```

### 6. Browser Console Tests

```javascript
// Access the matrix editor instance
window.matrixEditor

// View current matrix state
console.log(window.matrixEditor.matrix);

// Reset the matrix programmatically
window.matrixEditor.reset();

// Toggle a specific cell programmatically (row 0, col 1)
const cell = document.querySelector('.matrix8 tr:first-child td:nth-child(2)');
window.matrixEditor.toggleCell(0, 1, cell);
```

## Expected Output Format

### Example 1: Empty Matrix
```
00000000
00000000
00000000
00000000
00000000
00000000
00000000
00000000
```

### Example 2: Letter "H"
```
11000011
11000011
11000011
11111111
11000011
11000011
11000011
00000000
```

### Example 3: Single Pixel (row 0, col 1)
```
01000000
00000000
00000000
00000000
00000000
00000000
00000000
00000000
```

## Common Issues & Solutions

### Issue: Cells don't respond to clicks
**Solution**: Check browser console for JavaScript errors. Verify matrix.js loaded correctly.

### Issue: Result box doesn't update
**Solution**: Check if `result_code` div exists in HTML template.

### Issue: output.txt not created
**Solutions**:
- Verify `output/` directory exists and is writable
- Check PHP error logs
- Verify api.php is accessible

### Issue: Server not starting
**Solution**: 
- Check if port 8000 is already in use
- Try a different port: `php -S localhost:8080`
- Verify PHP 8.4 is installed: `php -v`

## Performance Tests

### Load Test
1. Rapidly click many cells
2. **Expected**: No lag or freezing
3. **Expected**: All cells update correctly
4. **Expected**: File saves without errors

### Memory Test
1. Toggle cells for extended period
2. **Expected**: No memory leaks (check browser DevTools)
3. **Expected**: Consistent performance

## Browser Compatibility

Test in multiple browsers:
- [ ] Chrome/Edge (should work perfectly)
- [ ] Firefox (should work perfectly)
- [ ] Safari (should work perfectly)
- [ ] Opera (should work perfectly)

## Manual Testing Checklist

- [ ] Application loads without errors
- [ ] Matrix displays correctly (8x8 grid)
- [ ] Cells toggle on click
- [ ] Visual feedback (black cells, hover effect)
- [ ] Result box displays correct binary output
- [ ] output.txt file is created
- [ ] output.txt contains correct data (8 lines, 8 chars each)
- [ ] No JavaScript errors in console
- [ ] No PHP errors in server log
- [ ] API endpoints respond correctly
- [ ] Multiple rapid clicks work correctly

## Automated Testing (Future)

### PHP Unit Tests
```bash
# Future: Install PHPUnit
composer require --dev phpunit/phpunit

# Run tests
./vendor/bin/phpunit tests/
```

### JavaScript Tests
```bash
# Future: Install Jest
npm install --save-dev jest

# Run tests
npm test
```

## Regression Testing

After making changes, verify:
1. All basic functionality still works
2. No new console errors
3. File generation still works
4. API endpoints still respond correctly
5. Visual styling remains consistent

## Test Data

### Test Pattern 1: Checkboard
Alternate clicking cells in a checkerboard pattern

### Test Pattern 2: Border
Click all edge cells to create a border

### Test Pattern 3: X Pattern
Click cells diagonally to create an X

### Test Pattern 4: Full Fill
Click all 64 cells (should see all 1s in output)
