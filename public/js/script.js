document.addEventListener('DOMContentLoaded', function () {

    const navbar =
        document.querySelector('.navbar');


    window.addEventListener('scroll', function () {

        if (window.scrollY > 50) {

            navbar.classList.add('scrolled');

        } else {

            navbar.classList.remove('scrolled');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Tutup navbar mobile setelah menu diklik
    |--------------------------------------------------------------------------
    */

    const navLinks =
        document.querySelectorAll('.navbar .nav-link');

    const navbarCollapse =
        document.querySelector('#mainNavbar');


    navLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            if (
                navbarCollapse &&
                navbarCollapse.classList.contains('show')
            ) {

                const collapse =
                    bootstrap.Collapse
                        .getInstance(navbarCollapse);

                if (collapse) {
                    collapse.hide();
                }

            }

        });

    });

});
/* =====================================================
   UNIFORM SLIDER
===================================================== */

const uniformData = [

    {
        day: 'SENIN',
        number: '01',
        title: 'Seragam Senin',
        image: '/assets/images/uniform/senin.jpeg',
        description:
            'Seragam formal sekolah yang digunakan pada hari Senin.'
    },

    {
        day: 'SELASA',
        number: '02',
        title: 'Seragam Selasa',
        image: '/assets/images/uniform/selasa.jpeg',
        description:
            'Seragam sekolah untuk kegiatan pembelajaran hari Selasa.'
    },

    {
        day: 'RABU',
        number: '03',
        title: 'Seragam Rabu',
        image: '/assets/images/uniform/rabu.jpeg',
        description:
            'Seragam yang digunakan siswa pada hari Rabu.'
    },

    {
        day: 'KAMIS',
        number: '04',
        title: 'Seragam Kamis',
        image: '/assets/images/uniform/kamis.jpeg',
        description:
            'Seragam untuk kegiatan sekolah pada hari Kamis.'
    },

    {
        day: 'JUMAT',
        number: '05',
        title: 'Seragam Jumat',
        image: '/assets/images/uniform/jumat.jpeg',
        description:
            'Seragam yang digunakan pada hari Jumat.'
    },
    {
        day: 'SABTU',
        number: '06',
        title: 'Seragam Sabtu',
        image: '/assets/images/uniform/senin.jpeg',
        description:
            'Seragam formal sekolah yang digunakan pada hari Sabtu.'
    },

];


let currentUniform = 0;


const uniformImage =
    document.getElementById('uniformImage');

const uniformDay =
    document.getElementById('uniformDay');

const uniformDayNumber =
    document.getElementById('uniformDayNumber');

const uniformTitle =
    document.getElementById('uniformTitle');

const uniformDescription =
    document.getElementById('uniformDescription');

const uniformButtons =
    document.querySelectorAll('.uniform-day-btn');

const uniformPrev =
    document.getElementById('uniformPrev');

const uniformNext =
    document.getElementById('uniformNext');


function changeUniform(index) {

    if (!uniformImage) {
        return;
    }


    currentUniform = index;


    const data =
        uniformData[currentUniform];


    uniformImage.classList.add('fade');


    setTimeout(function () {

        uniformImage.src = data.image;

        uniformImage.alt =
            `Seragam ${data.day} SMK PGRI 3 Denpasar`;

        uniformDay.textContent =
            data.day;

        uniformDayNumber.textContent =
            data.number;

        uniformTitle.textContent =
            data.title;

        uniformDescription.textContent =
            data.description;


        uniformButtons.forEach(function (button) {

            button.classList.remove('active');

        });


        if (uniformButtons[currentUniform]) {

            uniformButtons[currentUniform]
                .classList.add('active');

        }


        uniformImage.classList.remove('fade');

    }, 200);

}


/* DAY BUTTON */

uniformButtons.forEach(function (button) {

    button.addEventListener('click', function () {

        const index =
            parseInt(
                this.dataset.day
            );

        changeUniform(index);

    });

});


/* NEXT */

if (uniformNext) {

    uniformNext.addEventListener('click', function () {

        currentUniform++;

        if (currentUniform >= uniformData.length) {

            currentUniform = 0;

        }

        changeUniform(currentUniform);

    });

}


/* PREVIOUS */

if (uniformPrev) {

    uniformPrev.addEventListener('click', function () {

        currentUniform--;

        if (currentUniform < 0) {

            currentUniform =
                uniformData.length - 1;

        }

        changeUniform(currentUniform);

    });

}
/* =====================================================
   360° SCHOOL TOUR
===================================================== */

document.addEventListener('DOMContentLoaded', function () {

    const viewerElement =
        document.getElementById('school360');


    if (!viewerElement) {

        console.warn(
            'Element #school360 tidak ditemukan.'
        );

        return;
    }


    if (typeof pannellum === 'undefined') {

        console.error(
            'Pannellum belum berhasil dimuat.'
        );

        return;
    }


    console.log(
        'Pannellum berhasil dimuat.'
    );


    const viewer = pannellum.viewer(
        'school360',
        {

            type: 'equirectangular',

            panorama:
                '/assets/images/360/sekolah.jpg',

            autoLoad: true,

            autoRotate: -2,

            autoRotateInactivityDelay: 3000,

            showZoomCtrl: true,

            showFullscreenCtrl: true,

            compass: true,

            mouseZoom: true,

            draggable: true,

            keyboardZoom: true,

            touchPanSpeedCoeffFactor: 1,

            hfov: 100,

            minHfov: 50,

            maxHfov: 120,

            pitch: 0,

            yaw: 0,

            hotSpots: []

        }
    );


    viewer.on(
        'load',
        function () {

            console.log(
                '360° panorama berhasil dimuat.'
            );

        }
    );


    viewer.on(
        'error',
        function (error) {

            console.error(
                'Gagal memuat panorama 360°:',
                error
            );

        }
    );

});



