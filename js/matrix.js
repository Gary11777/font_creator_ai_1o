/**
 * Matrix Editor for 8x8 Font Creator
 * Handles cell toggling and server communication
 */

class MatrixEditor {
    constructor() {
        this.matrix = Array(8).fill(null).map(() => Array(8).fill(0));
        this.matrixTable = null;
        this.resultDiv = null;
    }

    /**
     * Initialize the matrix editor
     */
    init() {
        this.matrixTable = document.querySelector('.matrix8');
        this.resultDiv = document.getElementById('result_code');
        
        if (!this.matrixTable) {
            console.error('Matrix table not found');
            return;
        }

        this.attachEventListeners();
        this.displayMatrix();
    }

    /**
     * Attach click event listeners to all cells
     */
    attachEventListeners() {
        const rows = this.matrixTable.querySelectorAll('tr');
        rows.forEach((row, rowIndex) => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, colIndex) => {
                cell.addEventListener('click', () => {
                    this.toggleCell(rowIndex, colIndex, cell);
                });
            });
        });
    }

    /**
     * Toggle a cell's state (0 <-> 1)
     */
    toggleCell(row, col, cellElement) {
        // Toggle the matrix value
        this.matrix[row][col] = this.matrix[row][col] === 0 ? 1 : 0;
        
        // Update visual state
        if (this.matrix[row][col] === 1) {
            cellElement.classList.add('active');
        } else {
            cellElement.classList.remove('active');
        }

        // Send to server and display result
        this.saveToServer();
        this.displayMatrix();
    }

    /**
     * Display the matrix as text in the result div
     */
    displayMatrix() {
        if (!this.resultDiv) return;
        
        let output = '';
        this.matrix.forEach(row => {
            output += row.join('') + '\n';
        });
        
        this.resultDiv.textContent = output;
    }

    /**
     * Send matrix data to the server via AJAX
     */
    async saveToServer() {
        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'save_matrix',
                    matrix: this.matrix
                })
            });

            const result = await response.json();
            
            if (result.success) {
                console.log('Matrix saved successfully');
            } else {
                console.error('Error saving matrix:', result.message);
            }
        } catch (error) {
            console.error('Network error:', error);
        }
    }

    /**
     * Reset the entire matrix
     */
    reset() {
        this.matrix = Array(8).fill(null).map(() => Array(8).fill(0));
        
        // Remove active class from all cells
        const cells = this.matrixTable.querySelectorAll('td');
        cells.forEach(cell => cell.classList.remove('active'));
        
        this.saveToServer();
        this.displayMatrix();
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const editor = new MatrixEditor();
    editor.init();
    
    // Make editor globally accessible for console debugging
    window.matrixEditor = editor;
});
