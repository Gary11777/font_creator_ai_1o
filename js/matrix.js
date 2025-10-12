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
        this.generateBtn = document.getElementById('generate-file-btn');
        this.resetBtn = document.getElementById('reset-btn');
        
        if (!this.matrixTable) {
            console.error('Matrix table not found');
            return;
        }

        this.attachEventListeners();
        this.attachButtonListeners();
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
                console.log('Matrix saved successfully to:', result.data.filepath);
                this.showStatus('File generated successfully!', 'success');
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
        this.matrix = Array(8).fill(null).map(() => Array(8).fill(0));
        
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
