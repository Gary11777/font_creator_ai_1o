/**
 * Matrix Editor for 8x8 Font Creator
 * Handles cell toggling and server communication
 */

class MatrixEditor {
    constructor() {
        this.rows = 8;
        this.cols = 8;
        this.matrix = Array(this.rows).fill(null).map(() => Array(this.cols).fill(0));
        this.matrixTable = null;
        this.resultDiv = null;
        this.matrixTitle = null;
        this.dimensionButtons = [];
    }

    /**
     * Initialize the matrix editor
     */
    init() {
        this.matrixTable = document.getElementById('matrix-table');
        this.resultDiv = document.getElementById('result_code');
        this.matrixTitle = document.getElementById('matrix-title');
        this.generateBtn = document.getElementById('generate-file-btn');
        this.resetBtn = document.getElementById('reset-btn');
        this.dimensionButtons = document.querySelectorAll('#left_menu .left-menu');
        
        if (!this.matrixTable) {
            console.error('Matrix table not found');
            return;
        }

        this.attachDimensionButtonListeners();
        this.attachButtonListeners();
        this.generateMatrixTable();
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
     * Attach event listeners to dimension buttons
     */
    attachDimensionButtonListeners() {
        this.dimensionButtons.forEach(button => {
            button.addEventListener('click', () => {
                const rows = parseInt(button.getAttribute('data-rows'));
                const cols = parseInt(button.getAttribute('data-cols'));
                this.switchDimension(rows, cols);
                
                // Update active state
                this.dimensionButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
            });
        });
    }

    /**
     * Switch to a different matrix dimension
     */
    switchDimension(rows, cols) {
        this.rows = rows;
        this.cols = cols;
        this.matrix = Array(this.rows).fill(null).map(() => Array(this.cols).fill(0));
        this.updateTitle();
        this.generateMatrixTable();
        this.displayMatrix();
    }

    /**
     * Update the matrix title
     */
    updateTitle() {
        if (this.matrixTitle) {
            this.matrixTitle.textContent = `Character Editor: ${this.rows}×${this.cols} Pixels`;
        }
    }

    /**
     * Generate the matrix table dynamically
     */
    generateMatrixTable() {
        // Clear existing table
        this.matrixTable.innerHTML = '';
        
        // Set fixed cell size to 28px for all matrices
        this.matrixTable.style.setProperty('--cell-size', '28px');
        
        // Generate rows and cells
        for (let i = 0; i < this.rows; i++) {
            const row = document.createElement('tr');
            for (let j = 0; j < this.cols; j++) {
                const cell = document.createElement('td');
                cell.addEventListener('click', () => {
                    this.toggleCell(i, j, cell);
                });
                row.appendChild(cell);
            }
            this.matrixTable.appendChild(row);
        }
    }

    /**
     * Attach button event listeners
     */
    attachButtonListeners() {
        if (this.generateBtn) {
            this.generateBtn.addEventListener('click', () => {
                this.saveToServer();
            });
        }

        if (this.resetBtn) {
            this.resetBtn.addEventListener('click', () => {
                this.reset();
            });
        }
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

        // Display result (but don't save to server yet)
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
            this.showStatus('Generating file...', 'info');
            
            // Generate dimension-specific filename
            const filename = `output_${this.rows}x${this.cols}.txt`;
            
            const response = await fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'save_matrix',
                    matrix: this.matrix,
                    rows: this.rows,
                    cols: this.cols,
                    filename: filename
                })
            });

            const result = await response.json();
            
            if (result.success) {
                console.log('Matrix saved successfully to:', result.data.filepath);
                this.showStatus(`File generated: ${result.data.filename}`, 'success');
            } else {
                console.error('Error saving matrix:', result.message);
                this.showStatus('Error: ' + result.message, 'error');
            }
        } catch (error) {
            console.error('Network error:', error);
            this.showStatus('Network error: Could not save file', 'error');
        }
    }

    /**
     * Show status message to user
     */
    showStatus(message, type = 'info') {
        // Create or get status element
        let statusEl = document.getElementById('status-message');
        if (!statusEl) {
            statusEl = document.createElement('div');
            statusEl.id = 'status-message';
            statusEl.className = 'status-message';
            const buttonContainer = document.querySelector('.button-container');
            if (buttonContainer) {
                buttonContainer.appendChild(statusEl);
            }
        }

        statusEl.textContent = message;
        statusEl.className = 'status-message status-' + type;
        statusEl.style.display = 'block';

        // Auto-hide after 3 seconds
        setTimeout(() => {
            statusEl.style.display = 'none';
        }, 3000);
    }

    /**
     * Reset the entire matrix
     */
    reset() {
        this.matrix = Array(this.rows).fill(null).map(() => Array(this.cols).fill(0));
        
        // Remove active class from all cells
        const cells = this.matrixTable.querySelectorAll('td');
        cells.forEach(cell => cell.classList.remove('active'));
        
        this.displayMatrix();
        this.showStatus('Matrix reset', 'info');
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const editor = new MatrixEditor();
    editor.init();
    
    // Make editor globally accessible for console debugging
    window.matrixEditor = editor;
});
