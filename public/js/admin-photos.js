// Admin Photo Management JavaScript
(function () {
    'use strict';

    const baseUrl = window.location.origin + window.location.pathname.split('?')[0].replace(/\/[^\/]*$/, '/');

    // Photo deletion handler
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('delete-photo-btn')) {
            e.preventDefault();

            const photoId = e.target.getAttribute('data-photo-id');
            const photoItem = e.target.closest('.photo-item');

            if (!confirm('Hapus foto ini?')) {
                return;
            }

            // Make AJAX request to delete photo
            fetch(baseUrl + '?url=admin/photoDelete/' + photoId, {
                method: 'GET',
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove photo from UI
                        photoItem.remove();
                        updatePhotoCount();
                        alert('Foto berhasil dihapus');
                    } else {
                        alert('Gagal menghapus foto');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus foto');
                });
        }
    });

    // Set primary photo handler
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('set-primary-btn')) {
            e.preventDefault();

            const photoId = e.target.getAttribute('data-photo-id');
            const propertyId = e.target.getAttribute('data-property-id');
            const photoItem = e.target.closest('.photo-item');

            // Make AJAX request to set primary photo
            const formData = new FormData();
            formData.append('photo_id', photoId);
            formData.append('property_id', propertyId);

            fetch(baseUrl + '?url=admin/photoSetPrimary', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update UI to reflect new primary photo
                        document.querySelectorAll('.photo-item').forEach(item => {
                            item.classList.remove('primary');
                            const badge = item.querySelector('.photo-badge');
                            if (badge) badge.remove();
                            const setPrimaryBtn = item.querySelector('.set-primary-btn');
                            if (setPrimaryBtn) setPrimaryBtn.style.display = 'inline-block';
                        });

                        photoItem.classList.add('primary');
                        const badge = document.createElement('span');
                        badge.className = 'photo-badge';
                        badge.textContent = 'Primary';
                        photoItem.insertBefore(badge, photoItem.firstChild);
                        e.target.style.display = 'none';

                        alert('Foto utama berhasil diubah');
                    } else {
                        alert('Gagal mengubah foto utama');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengubah foto utama');
                });
        }
    });

    // Upload preview with validation
    const photoInput = document.querySelector('input[name="photos[]"]');
    if (photoInput) {
        photoInput.addEventListener('change', function (e) {
            const files = e.target.files;
            const previewContainer = document.getElementById('uploadPreview');
            const previewGrid = document.getElementById('previewGrid');
            const fileCountDiv = document.getElementById('fileCount');
            const fileCountNumber = document.getElementById('fileCountNumber');

            if (!previewContainer || !previewGrid) return;

            // Update file count
            if (fileCountDiv && fileCountNumber) {
                if (files.length > 0) {
                    fileCountNumber.textContent = files.length;
                    fileCountDiv.style.display = 'block';

                    // Color code based on count
                    if (files.length < 3) {
                        fileCountDiv.style.color = '#f59e0b'; // Orange
                    } else if (files.length > 5) {
                        fileCountDiv.style.color = '#ef4444'; // Red
                    } else {
                        fileCountDiv.style.color = '#10b981'; // Green
                    }
                } else {
                    fileCountDiv.style.display = 'none';
                }
            }

            if (files.length > 0) {
                previewGrid.innerHTML = '';

                Array.from(files).forEach((file, index) => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const previewItem = document.createElement('div');
                            previewItem.className = 'preview-item';
                            previewItem.innerHTML = '<img src="' + e.target.result + '" alt="Preview ' + (index + 1) + '">';
                            previewGrid.appendChild(previewItem);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                previewContainer.classList.add('active');
            } else {
                previewContainer.classList.remove('active');
            }
        });
    }

    // Form validation before submit
    const propertyForm = document.querySelector('form[action*="propertySave"]');
    if (propertyForm && photoInput) {
        propertyForm.addEventListener('submit', function (e) {
            const existingPhotos = document.querySelectorAll('.photo-item').length;
            const newPhotos = photoInput.files.length;
            const totalPhotos = existingPhotos + newPhotos;

            // Only validate if it's a new property (no existing photos)
            if (existingPhotos === 0) {
                if (newPhotos < 3) {
                    e.preventDefault();
                    alert('⚠️ Minimal upload 3 foto untuk properti baru!\n\nAnda baru memilih ' + newPhotos + ' foto.\n\nTip: Tekan Ctrl (Windows) atau Cmd (Mac) saat memilih file untuk memilih banyak foto sekaligus.');
                    photoInput.focus();
                    return false;
                }
                if (newPhotos > 5) {
                    e.preventDefault();
                    alert('⚠️ Maksimal upload 5 foto!\n\nAnda memilih ' + newPhotos + ' foto.');
                    photoInput.focus();
                    return false;
                }
            } else {
                // For existing properties, check total doesn't exceed 5
                if (totalPhotos > 5) {
                    e.preventDefault();
                    alert('⚠️ Total foto tidak boleh lebih dari 5!\n\nFoto yang sudah ada: ' + existingPhotos + '\nFoto yang akan diupload: ' + newPhotos + '\nTotal: ' + totalPhotos);
                    return false;
                }
            }
        });
    }

    // Update photo count
    function updatePhotoCount() {
        const photoItems = document.querySelectorAll('.photo-item');
        const count = photoItems.length;
        const countElement = document.getElementById('photoCount');

        if (countElement) {
            countElement.textContent = count + ' foto';

            if (count >= 5) {
                countElement.classList.add('limit-reached');
                countElement.classList.remove('at-minimum');
            } else if (count < 3) {
                countElement.classList.add('at-minimum');
                countElement.classList.remove('limit-reached');
            } else {
                countElement.classList.remove('limit-reached', 'at-minimum');
            }
        }
    }

    // Initialize photo count on page load
    if (document.getElementById('photoCount')) {
        updatePhotoCount();
    }
})();
