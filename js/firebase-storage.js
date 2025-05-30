/**
 * Firebase Storage Integration for Khareed Becho
 * 
 * This file handles image uploads to Firebase Storage, including:
 * - Firebase initialization
 * - Image upload with progress tracking
 * - URL retrieval for database storage
 * - Error handling
 */

// Initialize Firebase with configuration
function initializeFirebase() {
    // Check if Firebase is already initialized
    if (firebase.apps.length === 0) {
        // Fetch config from the window object (set in PHP)
        const firebaseConfig = window.firebaseConfig;
        
        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        console.log('Firebase initialized successfully');
    }
    
    // Return the storage reference
    return firebase.storage();
}

/**
 * Upload an image to Firebase Storage
 * 
 * @param {File} file - The file object to upload
 * @param {string} folder - The storage folder path (e.g., 'products/')
 * @param {string} customFilename - Optional custom filename
 * @param {function} progressCallback - Callback for upload progress updates
 * @returns {Promise<string>} - Promise resolving to the download URL
 */
function uploadImageToFirebase(file, folder, customFilename = null, progressCallback = null) {
    return new Promise((resolve, reject) => {
        try {
            // Initialize Firebase Storage
            const storage = initializeFirebase();
            const storageRef = storage.ref();
            
            // Generate a secure filename if not provided
            const filename = customFilename || `${Date.now()}_${file.name.replace(/[^a-zA-Z0-9.]/g, '_')}`;
            
            // Create a reference to the file location
            const imageRef = storageRef.child(`${folder}${filename}`);
            
            // Start the upload
            const uploadTask = imageRef.put(file, {
                contentType: file.type
            });
            
            // Monitor upload progress
            uploadTask.on('state_changed', 
                // Progress function
                (snapshot) => {
                    const progress = (snapshot.bytesTransferred / snapshot.totalBytes) * 100;
                    console.log(`Upload progress: ${progress.toFixed(2)}%`);
                    
                    // Call progress callback if provided
                    if (typeof progressCallback === 'function') {
                        progressCallback(progress);
                    }
                    
                    // Update UI elements if they exist
                    const progressBar = document.getElementById('firebase-upload-progress');
                    if (progressBar) {
                        progressBar.value = progress;
                        
                        const progressLabel = document.getElementById('firebase-upload-progress-label');
                        if (progressLabel) {
                            progressLabel.textContent = `${progress.toFixed(2)}%`;
                        }
                    }
                },
                // Error function
                (error) => {
                    console.error('Upload failed:', error);
                    reject(error);
                },
                // Success function
                () => {
                    // Get the download URL
                    uploadTask.snapshot.ref.getDownloadURL().then((downloadURL) => {
                        console.log('File uploaded successfully. Download URL:', downloadURL);
                        resolve(downloadURL);
                    }).catch((error) => {
                        console.error('Error getting download URL:', error);
                        reject(error);
                    });
                }
            );
        } catch (error) {
            console.error('Error initializing upload:', error);
            reject(error);
        }
    });
}

/**
 * Delete an image from Firebase Storage
 * 
 * @param {string} imageUrl - The full Firebase Storage URL of the image
 * @returns {Promise<void>} - Promise resolving when deletion is complete
 */
function deleteImageFromFirebase(imageUrl) {
    return new Promise((resolve, reject) => {
        try {
            // Initialize Firebase Storage
            const storage = initializeFirebase();
            
            // Create a reference to the file from the full URL
            const imageRef = storage.refFromURL(imageUrl);
            
            // Delete the file
            imageRef.delete().then(() => {
                console.log('File deleted successfully');
                resolve();
            }).catch((error) => {
                console.error('Error deleting file:', error);
                reject(error);
            });
        } catch (error) {
            console.error('Error initializing deletion:', error);
            reject(error);
        }
    });
}

/**
 * Create a progress UI for Firebase uploads
 * 
 * @param {string} containerId - The ID of the container element
 * @returns {Object} - Object with show and hide methods
 */
function createFirebaseUploadProgressUI(containerId = 'firebase-upload-container') {
    // Create or get the container
    let container = document.getElementById(containerId);
    
    if (!container) {
        container = document.createElement('div');
        container.id = containerId;
        container.className = 'firebase-upload-container';
        document.body.appendChild(container);
    }
    
    // Create the progress elements if they don't exist
    if (!document.getElementById('firebase-upload-progress')) {
        // Create the progress container
        const progressContainer = document.createElement('div');
        progressContainer.className = 'firebase-upload-progress-container';
        
        // Create the label
        const label = document.createElement('div');
        label.id = 'firebase-upload-progress-label';
        label.className = 'firebase-upload-progress-label';
        label.textContent = '0%';
        
        // Create the progress bar
        const progressBar = document.createElement('progress');
        progressBar.id = 'firebase-upload-progress';
        progressBar.className = 'firebase-upload-progress';
        progressBar.value = 0;
        progressBar.max = 100;
        
        // Add elements to the container
        progressContainer.appendChild(label);
        progressContainer.appendChild(progressBar);
        container.appendChild(progressContainer);
        
        // Add some basic styles
        const style = document.createElement('style');
        style.textContent = `
            .firebase-upload-container {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: rgba(255, 255, 255, 0.9);
                padding: 15px;
                border-radius: 5px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                z-index: 9999;
                display: none;
            }
            .firebase-upload-progress-container {
                width: 250px;
            }
            .firebase-upload-progress {
                width: 100%;
                height: 20px;
            }
            .firebase-upload-progress-label {
                text-align: center;
                margin-bottom: 5px;
                font-weight: bold;
            }
        `;
        document.head.appendChild(style);
    }
    
    // Return methods to show/hide the progress UI
    return {
        show: function() {
            container.style.display = 'block';
        },
        hide: function() {
            container.style.display = 'none';
            document.getElementById('firebase-upload-progress').value = 0;
            document.getElementById('firebase-upload-progress-label').textContent = '0%';
        },
        setProgress: function(progress) {
            document.getElementById('firebase-upload-progress').value = progress;
            document.getElementById('firebase-upload-progress-label').textContent = `${progress.toFixed(2)}%`;
        }
    };
}