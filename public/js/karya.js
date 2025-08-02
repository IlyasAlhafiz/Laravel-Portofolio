        document.addEventListener('DOMContentLoaded', function () {
            const coverInput = document.getElementById('cover');
            const tambahanWrapper = document.getElementById('foto-tambahan-wrapper');
            const fotoContainer = document.getElementById('foto-container');
            const form = document.getElementById('formKarya');
            const fotoError = document.getElementById('fotoError');
            const labelFotoTambahan = document.getElementById('labelFotoTambahan');

            const judulInput = document.getElementById('judul');
            const judulError = document.getElementById('judul-error');
            if (judulInput) {
                judulInput.addEventListener('input', function () {
                    judulInput.classList.remove('is-invalid');
                    if (judulError) {
                        judulError.style.display = 'none';
                    }
                });
            }

            const deskripsiInput = document.getElementById('deskripsi');
            const deskripsiError = document.getElementById('deskripsi-error');
            if (deskripsiInput) {
                deskripsiInput.addEventListener('input', function () {
                    deskripsiInput.classList.remove('is-invalid');
                    if (deskripsiError) {
                        deskripsiError.style.display = 'none';
                    }
                });
            }

            const kategoriSelect = document.querySelector('select[name="kategori"]');
            const kategoriError = document.querySelector('select[name="kategori"]')?.nextElementSibling;
            if (kategoriSelect) {
                kategoriSelect.addEventListener('change', function () {
                    kategoriSelect.classList.remove('is-invalid');
                    if (kategoriError && kategoriError.classList.contains('invalid-feedback')) {
                        kategoriError.style.display = 'none';
                    }
                });
            }

            const coverError = document.querySelector('#cover.is-invalid')?.nextElementSibling;
            if (coverInput) {
                coverInput.addEventListener('change', function () {
                    coverInput.classList.remove('is-invalid');
                    const coverErrorDiv = coverInput.parentElement.querySelector('.invalid-feedback');
                    if (coverErrorDiv) {
                        coverErrorDiv.style.display = 'none';
                    }
                });
            }

            function updateFotoStatus() {
                const inputs = fotoContainer.querySelectorAll('input[type="file"]');
                let isOneFilled = false;
                inputs.forEach(input => {
                    if (input.files.length > 0) isOneFilled = true;
                });
            }

            coverInput.addEventListener('change', function () {
                if (coverInput.files.length > 0) {
                    tambahanWrapper.classList.remove('d-none');
                    labelFotoTambahan.classList.remove('d-none');
                } else {
                    tambahanWrapper.classList.add('d-none');
                    labelFotoTambahan.classList.add('d-none');
                    fotoContainer.innerHTML = `<input type="file" name="file_foto[]" class="form-control mb-2" accept="image/*">`;
                    fotoError.classList.add('d-none');
                }
            });

            fotoContainer.addEventListener('change', function (e) {
                if (e.target.tagName === 'INPUT' && e.target.type === 'file' && e.target.files.length > 0) {
                    const inputs = fotoContainer.querySelectorAll('input[type="file"]');
                    const isLast = e.target === inputs[inputs.length - 1];

                    let isFilled = false;
                    inputs.forEach(input => {
                        if (input.files.length > 0) isFilled = true;
                    });
                    if (isFilled) {
                        fotoError.classList.add('d-none');
                        inputs.forEach(input => input.classList.remove('is-invalid'));
                    }

                    if (inputs.length === 1 && !fotoContainer.querySelector('label.opsional-label')) {
                        const label = document.createElement('label');
                        label.textContent = 'Foto Tambahan Lainnya (Opsional)';
                        label.classList.add('form-label', 'opsional-label', 'mt-2');
                        fotoContainer.appendChild(label);
                    }

                    if (isLast) {
                        const newInput = document.createElement('input');
                        newInput.type = 'file';
                        newInput.name = 'file_foto[]';
                        newInput.accept = 'image/*';
                        newInput.classList.add('form-control', 'mb-2');
                        fotoContainer.appendChild(newInput);
                    }
                }
            });

            form.addEventListener('submit', function (e) {
                fotoError.classList.add('d-none');
                fotoContainer.querySelectorAll('input').forEach(i => i.classList.remove('is-invalid'));

                if (coverInput.files.length > 0) {
                    const fileFotoInputs = fotoContainer.querySelectorAll('input[type="file"]');
                    let isFotoTambahanDiisi = false;

                    fileFotoInputs.forEach(function (input) {
                        if (input.files.length > 0) {
                            isFotoTambahanDiisi = true;
                        }
                    });

                    if (!isFotoTambahanDiisi) {
                        e.preventDefault();
                        fotoError.classList.remove('d-none');
                        fotoContainer.querySelector('input').classList.add('is-invalid');
                    }
                }
            });
        });