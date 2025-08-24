import './bootstrap';

document.addEventListener('livewire:initialized', () => {
    // Mendengarkan event dari Livewire untuk mendapatkan lokasi saat check-in
    Livewire.on('get-geolocation-for-checkin', () => {
        getGeolocation((latitude, longitude, accuracy) => {
            Livewire.dispatch('processCheckIn', { latitude: latitude, longitude: longitude, accuracy: accuracy });
        }, (error_message) => {
            Livewire.dispatch('geolocation-error', { message: error_message });
        });
    });

    // Mendengarkan event dari Livewire untuk mendapatkan lokasi saat check-out
    Livewire.on('get-geolocation-for-checkout', () => {
        getGeolocation((latitude, longitude, accuracy) => {
            Livewire.dispatch('processCheckOut', { latitude: latitude, longitude: longitude, accuracy: accuracy });
        }, (error_message) => {
            Livewire.dispatch('geolocation-error', { message: error_message });
        });
    });
});


// Fungsi pembantu untuk mendapatkan lokasi GPS
function getGeolocation(successCallback, errorCallback) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                const accuracy = position.coords.accuracy; // Ambil nilai akurasi

                // Debugging di konsol (sangat penting untuk melihat akurasi)
                console.log('Lokasi GPS yang diterima:');
                console.log('Latitude:', latitude);
                console.log('Longitude:', longitude);
                console.log('Akurasi (meter):', accuracy);

                successCallback(latitude, longitude, accuracy);
            },
            (error) => {
                let errorMessage = '';
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = "Pengguna menolak izin Geolocation. Absensi memerlukan lokasi.";
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = "Informasi lokasi tidak tersedia. Coba lagi.";
                        break;
                    case error.TIMEOUT:
                        errorMessage = "Permintaan lokasi habis waktu. Pastikan sinyal GPS stabil.";
                        break;
                    default:
                        errorMessage = "Terjadi kesalahan yang tidak diketahui saat mendapatkan lokasi: " + error.message;
                        break;
                }
                console.error('Gagal mendapatkan lokasi GPS:', errorMessage);
                errorCallback('Gagal mendapatkan lokasi GPS: ' + errorMessage);
            },
            {
                enableHighAccuracy: true, // Berusaha mendapatkan akurasi setinggi mungkin
                timeout: 15000,           // Waktu maksimum untuk mendapatkan lokasi (15 detik)
                maximumAge: 0             // Jangan gunakan lokasi yang di-cache
            }
        );
    } else {
        errorCallback('Browser Anda tidak mendukung Geolocation.');
    }
}