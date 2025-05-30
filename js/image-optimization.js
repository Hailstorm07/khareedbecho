document.addEventListener('DOMContentLoaded', function() {
    initLazyLoading();
    setupResponsiveImages();
    initImageUploadOptimization();
    addImagePlaceholders();
});

function initLazyLoading() {
    const images = document.querySelectorAll('img:not([loading])');
    const imagesArray = Array.from(images);
    
    const headerHeight = document.querySelector('header')?.offsetHeight || 0;
    const heroSection = document.querySelector('.hero, .banner, .carousel');
    const heroHeight = heroSection ? heroSection.offsetHeight : 0;
    const aboveFoldThreshold = headerHeight + heroHeight + 200;
    
    imagesArray.forEach((img, index) => {
        const rect = img.getBoundingClientRect();
        const isAboveFold = rect.top < aboveFoldThreshold;
        
        if (index > 2 && !isAboveFold) {
            img.setAttribute('loading', 'lazy');
        }
    });
}

function setupResponsiveImages() {
    const contentImages = document.querySelectorAll('img:not(.img-fluid):not(.navbar-brand img):not(.logo img)');
    contentImages.forEach(img => {
        if (!img.classList.contains('img-thumbnail') && 
            !img.classList.contains('rounded-circle')) {
            img.classList.add('img-fluid');
        }
    });
}

function initImageUploadOptimization() {
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const files = e.target.files;
            if (!files.length) return;
            
            const optimizedFiles = new DataTransfer();
            let processedCount = 0;
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (!file.type.match('image.*')) {
                    optimizedFiles.items.add(file);
                    processedCount++;
                    checkIfComplete();
                    continue;
                }
                
                resizeAndOptimizeImage(file, 1200, 1200, 0.8, function(optimizedBlob) {
                    const optimizedFile = new File([optimizedBlob], file.name, {
                        type: 'image/jpeg',
                        lastModified: new Date().getTime()
                    });
                    
                    optimizedFiles.items.add(optimizedFile);
                    processedCount++;
                    checkIfComplete();
                });
            }
            
            function checkIfComplete() {
                if (processedCount === files.length) {
                    input.files = optimizedFiles.files;
                    
                    const event = new Event('change', { bubbles: true });
                    input.dispatchEvent(event);
                }
            }
        });
    });
    
    addImagePreviewFunctionality();
}

function resizeAndOptimizeImage(file, maxWidth, maxHeight, quality, callback) {
    const reader = new FileReader();
    reader.onload = function(event) {
        const img = new Image();
        img.onload = function() {
            let width = img.width;
            let height = img.height;
            
            if (width > maxWidth) {
                height = (height * maxWidth) / width;
                width = maxWidth;
            }
            
            if (height > maxHeight) {
                width = (width * maxHeight) / height;
                height = maxHeight;
            }
            
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);
            
            canvas.toBlob(function(blob) {
                callback(blob);
            }, 'image/jpeg', quality);
        };
        img.src = event.target.result;
    };
    reader.readAsDataURL(file);
}

function addImagePreviewFunctionality() {
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    
    fileInputs.forEach(input => {
        let previewContainer = document.querySelector(`#preview-${input.id}`);
        
        if (!previewContainer) {
            previewContainer = document.createElement('div');
            previewContainer.id = `preview-${input.id}`;
            previewContainer.className = 'image-preview-container mt-2 d-flex flex-wrap gap-2';
            input.parentNode.insertBefore(previewContainer, input.nextSibling);
        }
        
        input.addEventListener('change', function(e) {
            previewContainer.innerHTML = '';
            
            const files = e.target.files;
            if (!files.length) return;
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (!file.type.match('image.*')) continue;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewWrapper = document.createElement('div');
                    previewWrapper.className = 'image-container position-relative';
                    previewWrapper.style.width = '100px';
                    previewWrapper.style.height = '100px';
                    
                    const placeholder = document.createElement('div');
                    placeholder.className = 'placeholder';
                    previewWrapper.appendChild(placeholder);
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'img-thumbnail w-100 h-100 position-absolute top-0 start-0 object-fit-cover';
                    img.style.opacity = '0';
                    
                    img.onload = function() {
                        setTimeout(() => {
                            img.style.opacity = '1';
                            placeholder.style.opacity = '0';
                        }, 300);
                    };
                    
                    previewWrapper.appendChild(img);
                    previewContainer.appendChild(previewWrapper);
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

function addImagePlaceholders() {
    const contentImages = document.querySelectorAll('img:not(.navbar-brand img):not(.logo img)');
    
    contentImages.forEach(img => {
        if (img.parentNode.classList.contains('image-container')) return;
        
        const wrapper = document.createElement('div');
        wrapper.className = 'image-container';
        wrapper.style.position = 'relative';
        wrapper.style.overflow = 'hidden';
        wrapper.style.backgroundColor = '#f0f0f0';
        
        if (img.width && img.height) {
            wrapper.style.width = img.width + 'px';
            wrapper.style.height = img.height + 'px';
        } else {
            wrapper.style.width = '100%';
            const aspectRatio = img.getAttribute('height') && img.getAttribute('width') ?
                (img.getAttribute('height') / img.getAttribute('width') * 100) : 75;
            
            wrapper.style.paddingTop = aspectRatio + '%';
        }
        
        const placeholder = document.createElement('div');
        placeholder.className = 'placeholder';
        placeholder.style.position = 'absolute';
        placeholder.style.top = '0';
        placeholder.style.left = '0';
        placeholder.style.width = '100%';
        placeholder.style.height = '100%';
        placeholder.style.background = 'linear-gradient(90deg, #f0f0f0 0%, #e0e0e0 50%, #f0f0f0 100%)';
        placeholder.style.backgroundSize = '200% 100%';
        placeholder.style.animation = 'shimmer 1.5s infinite';
        
        img.parentNode.insertBefore(wrapper, img);
        wrapper.appendChild(placeholder);
        
        img.style.position = 'absolute';
        img.style.top = '0';
        img.style.left = '0';
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.objectFit = 'cover';
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
        wrapper.appendChild(img);
        
        if (img.complete) {
            img.style.opacity = '1';
            placeholder.style.opacity = '0';
        } else {
            img.onload = function() {
                img.style.opacity = '1';
                placeholder.style.opacity = '0';
            };
        }
    });
    
    if (!document.getElementById('shimmer-keyframes')) {
        const style = document.createElement('style');
        style.id = 'shimmer-keyframes';
        style.textContent = `
            @keyframes shimmer {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
        `;
        document.head.appendChild(style);
    }
}