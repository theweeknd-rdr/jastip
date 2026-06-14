// Mengambil konfigurasi jasa dan elemen utama daftar barang.
const itemsList = document.getElementById('itemsList');
const addItemButton = document.getElementById('addItemBtn');
const itemPlaceholder = itemsList.dataset.itemPlaceholder;
const acceptsAttachments = itemsList.dataset.acceptsAttachments === 'true';

// Membuat input lampiran untuk layanan yang menerima dokumen.
const createAttachmentField = (index) => acceptsAttachments ? `
    <div class="mt-4 space-y-2">
        <label class="block font-label-md text-label-md text-on-surface" data-item-file-label for="itemFiles${index}">File untuk Barang ${index + 1}</label>
        <label class="flex cursor-pointer items-center gap-3 rounded-lg border-2 border-dashed border-outline-variant bg-surface px-4 py-4 transition-all hover:border-primary hover:bg-surface-container">
            <span class="material-symbols-outlined text-primary text-[28px]">upload_file</span>
            <span class="grow">
                <span class="block font-label-md text-label-md text-on-surface">Pilih satu atau beberapa file</span>
                <span class="block font-label-sm text-label-sm text-on-surface-variant">PDF, JPG, PNG, atau Word. Maksimal 10 MB per file.</span>
            </span>
            <input class="sr-only" data-item-files id="itemFiles${index}" name="items[${index}][lampiran][]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,application/pdf,image/jpeg,image/png,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
        </label>
        <div class="hidden rounded-lg bg-surface-container px-4 py-3 text-sm text-on-surface-variant" data-file-list></div>
    </div>
` : '';

// Membuat satu baris barang baru.
const createItemRow = (index) => {
    const wrapper = document.createElement('div');
    wrapper.innerHTML = `
        <div class="rounded-lg border border-outline-variant/40 bg-surface-container-low px-4 py-4" data-item-row>
            <div class="mb-4 flex items-center justify-between gap-3">
                <p class="font-label-md text-label-md text-on-surface" data-item-title>Barang ${index + 1}</p>
                <button class="remove-item-btn inline-flex h-9 w-9 items-center justify-center rounded-lg text-on-surface-variant transition-all hover:bg-error-container hover:text-on-error-container active:scale-95" type="button" aria-label="Hapus barang">
                    <span class="material-symbols-outlined text-[20px]">delete</span>
                </button>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_140px]">
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" data-item-name-label for="itemName${index}">Nama Barang</label>
                    <div class="relative group">
                        <input class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md" data-item-name id="itemName${index}" name="items[${index}][nama_barang]" placeholder="${itemPlaceholder}" required type="text"/>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">shopping_bag</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" data-item-qty-label for="quantity${index}">Jumlah</label>
                    <div class="relative group">
                        <input class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md" data-item-qty id="quantity${index}" min="1" name="items[${index}][jumlah]" required type="number" value="1"/>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">production_quantity_limits</span>
                    </div>
                </div>
            </div>
            ${createAttachmentField(index)}
        </div>
    `.trim();

    return wrapper.firstElementChild;
};

// Menomori ulang input setelah barang ditambah atau dihapus.
const refreshItemRows = () => {
    const rows = itemsList.querySelectorAll('[data-item-row]');

    rows.forEach((row, index) => {
        const itemNumber = index + 1;
        const nameInput = row.querySelector('[data-item-name]');
        const quantityInput = row.querySelector('[data-item-qty]');
        const nameLabel = row.querySelector('[data-item-name-label]');
        const quantityLabel = row.querySelector('[data-item-qty-label]');
        const filesInput = row.querySelector('[data-item-files]');
        const fileLabel = row.querySelector('[data-item-file-label]');
        const removeButton = row.querySelector('.remove-item-btn');

        row.querySelector('[data-item-title]').textContent = `Barang ${itemNumber}`;
        nameInput.id = `itemName${index}`;
        nameInput.name = `items[${index}][nama_barang]`;
        quantityInput.id = `quantity${index}`;
        quantityInput.name = `items[${index}][jumlah]`;
        nameLabel.setAttribute('for', nameInput.id);
        quantityLabel.setAttribute('for', quantityInput.id);

        if (filesInput && fileLabel) {
            filesInput.id = `itemFiles${index}`;
            filesInput.name = `items[${index}][lampiran][]`;
            fileLabel.setAttribute('for', filesInput.id);
            fileLabel.textContent = `File untuk Barang ${itemNumber}`;
        }

        removeButton.classList.toggle('hidden', rows.length === 1);
    });
};

// Menampilkan nama dan ukuran file yang dipilih.
const showSelectedFiles = (filesInput) => {
    const fileList = filesInput.closest('[data-item-row]').querySelector('[data-file-list]');
    const files = Array.from(filesInput.files);

    fileList.classList.toggle('hidden', files.length === 0);
    fileList.innerHTML = '';

    files.forEach((file) => {
        const row = document.createElement('div');
        row.className = 'flex items-center justify-between gap-3 py-1';
        row.innerHTML = '<span class="truncate"></span><span class="shrink-0 text-xs"></span>';
        row.children[0].textContent = file.name;
        row.children[1].textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
        fileList.appendChild(row);
    });
};

// Mendaftarkan aksi tambah, hapus, dan pemilihan file.
addItemButton.addEventListener('click', () => {
    const nextIndex = itemsList.querySelectorAll('[data-item-row]').length;
    itemsList.appendChild(createItemRow(nextIndex));
    refreshItemRows();
});

itemsList.addEventListener('click', (event) => {
    const removeButton = event.target.closest('.remove-item-btn');

    if (removeButton) {
        removeButton.closest('[data-item-row]').remove();
        refreshItemRows();
    }
});

itemsList.addEventListener('change', (event) => {
    const filesInput = event.target.closest('[data-item-files]');

    if (filesInput) {
        showSelectedFiles(filesInput);
    }
});

// Memberikan efek gerak latar sederhana tanpa memengaruhi data form.
window.addEventListener('mousemove', (event) => {
    const moveX = (event.clientX - window.innerWidth / 2) * 0.01;
    const moveY = (event.clientY - window.innerHeight / 2) * 0.01;
    document.querySelector('main').style.backgroundPosition = `${50 + moveX}% ${50 + moveY}%`;
});

refreshItemRows();
