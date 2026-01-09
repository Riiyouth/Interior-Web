import Alpine from 'alpinejs';

Alpine.data('profilePage', (initialPhoto = '') => ({
    photoUrl: initialPhoto,
    showCropModal: false,
    tempPhotoUrl: '',
    zoom: 100,
    offsetX: 0,
    offsetY: 0,
    init() {
        this.$watch('showCropModal', (v) => document.body.classList.toggle('overflow-hidden', v));
    },
    transformStyle() {
        return `transform: scale(${this.zoom / 100}) translate(${this.offsetX}px, ${this.offsetY}px)`;
    },
    resetTransform() {
        this.zoom = 100;
        this.offsetX = 0;
        this.offsetY = 0;
    },
    closeModal() {
        this.showCropModal = false;
        this.tempPhotoUrl = '';
        this.$refs.photoInput && (this.$refs.photoInput.value = '');
    },
    confirmPhoto() {
        this.photoUrl = this.tempPhotoUrl || this.photoUrl;
        this.closeModal();
    },
    handleFileChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (r) => {
            this.tempPhotoUrl = r.target.result;
            this.showCropModal = true;
            this.resetTransform();
        };
        reader.readAsDataURL(file);
    },
    startDrag(event) {
        const startX = event.clientX;
        const startY = event.clientY;
        const startOffsetX = this.offsetX;
        const startOffsetY = this.offsetY;
        const move = (moveEvent) => {
            this.offsetX = startOffsetX + (moveEvent.clientX - startX);
            this.offsetY = startOffsetY + (moveEvent.clientY - startY);
        };
        const up = () => {
            document.removeEventListener('mousemove', move);
            document.removeEventListener('mouseup', up);
        };
        document.addEventListener('mousemove', move);
        document.addEventListener('mouseup', up);
    },
}));
