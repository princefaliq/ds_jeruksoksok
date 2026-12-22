// resources/js/composables/useSweetAlert.ts

import Swal from 'sweetalert2';

export function useSweetAlert() {
    const confirmDelete = (name: string, onConfirm: () => void) => {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            html: `Anda akan menghapus user <strong>"${name}"</strong>. Tindakan ini tidak dapat dibatalkan!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                onConfirm();
            }
        });
    };

    const success = (message: string) => {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    };

    const error = (message: string) => {
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    };

    const warning = (message: string) => {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    };

    const info = (message: string) => {
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    };

    // ✅ Tambahan: Konfirmasi umum (untuk aksi lain)
    const confirmAction = (title: string, text: string, onConfirm: () => void) => {
        Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, lanjutkan!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                onConfirm();
            }
        });
    };

    return {
        confirmDelete,
        success,
        error,
        warning,
        info,
        confirmAction,
    };
}
