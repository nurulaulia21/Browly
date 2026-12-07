// Tambahkan script ini pada layout utama sebelum </body>
document.addEventListener('DOMContentLoaded', () => {
    const pollUrl = '/notifications/poll';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Fungsi helper jika chat dibuka menggunakan modal pop-up (bukan pindah halaman)
    window.markBookingChatAsRead = function(bookingId) {
        // 1. Langsung sembunyikan badge angka di tombol chat
        document.querySelectorAll(`[data-chat-badge="${bookingId}"]`).forEach(badge => {
            badge.classList.add('hidden');
            badge.classList.remove('flex');
        });

        // 2. Update status is_read = true di database
        if (csrfToken) {
            fetch(`/chat/${bookingId}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).catch(() => {});
        }
    };

    // Auto-refresh badge setiap 6 detik (muncul lagi jika ada balasan baru)
    setInterval(() => {
        fetch(pollUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.ok ? res.json() : null)
        .then(data => {
            if (!data) return;

            // 1. Update badge lonceng notifikasi di pojok atas
            const notifBadge = document.getElementById('navbar-notif-badge');
            if (notifBadge) {
                if (data.unread_notifications > 0) {
                    notifBadge.textContent = data.unread_notifications > 99 ? '99+' : data.unread_notifications;
                    notifBadge.classList.remove('hidden');
                    notifBadge.classList.add('flex');
                } else {
                    notifBadge.classList.add('hidden');
                    notifBadge.classList.remove('flex');
                }
            }

            // 2. Update badge angka pada semua tombol "Chat Pemilik" & "Buka Chat"
            const perBooking = data.unread_chats_per_booking || {};
            document.querySelectorAll('[data-chat-badge]').forEach(badge => {
                const bookingId = badge.getAttribute('data-chat-badge');
                const count = perBooking[bookingId] || 0;

                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.classList.remove('hidden');
                    badge.classList.add('flex');
                } else {
                    badge.classList.add('hidden');
                    badge.classList.remove('flex');
                }
            });
        })
        .catch(() => {});
    }, 6000);
});
