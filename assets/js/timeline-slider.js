jQuery(function ($) {
    const datesRoot = document.querySelector('.timeline-dates');
    const marker = document.querySelector('.active-marker');
    const dateItems = Array.from(datesRoot.querySelectorAll('li'));
    const dots = dateItems.map(li => li.querySelector('.dot'));

    // Helper: get vertical center relative to timeline container
    function dotCenterY(dotEl) {
        const rootRect = datesRoot.getBoundingClientRect();
        const dotRect = dotEl.getBoundingClientRect();
        const center = (dotRect.top + dotRect.bottom) / 2;
        return center - rootRect.top - (marker.offsetHeight / 2);
    }

    let dotCenters = [];
    function computeDotCenters() {
        dotCenters = dots.map(dotCenterY);
    }

    function placeMarkerByFloatIndex(iFloat) {
        const maxIndex = dotCenters.length - 1;
        const clamped = Math.max(0, Math.min(maxIndex, iFloat));
        const lower = Math.floor(clamped);
        const upper = Math.min(maxIndex, lower + 1);
        const t = clamped - lower;
        const y = dotCenters[lower] + (dotCenters[upper] - dotCenters[lower]) * t;

        marker.style.transition = 'none';
        marker.style.top = y + 'px';
    }

    function snapMarkerToIndex(index) {
        const y = dotCenters[index];
        marker.style.transition = 'top 0.2s ease';
        marker.style.top = y + 'px';
    }

    function setActiveDate(index) {
        dateItems.forEach((li, i) => li.classList.toggle('active', i === index));
    }

    const swiper = new Swiper('.timeline-swiper', {
        direction: 'horizontal',
        slidesPerView: 1,
        spaceBetween: 20,
        speed: 500,
        loop: false,
        autoHeight: true,
        on: {
            setTranslate(swiperInstance, translate) {
                const total = swiper.slides.length - 1;
                const iFloat = swiper.progress * total;
                placeMarkerByFloatIndex(iFloat);
            },
            slideChangeTransitionStart() {
                const idx = swiper.realIndex;
                setActiveDate(idx);
            },
            resize() {
                computeDotCenters();
                snapMarkerToIndex(swiper.realIndex);
            },
            afterInit() {
                computeDotCenters();
                snapMarkerToIndex(0);
            }
        }
    });

    // Click dates to slide
    dateItems.forEach((li, index) => {
        li.addEventListener('click', () => {
            swiper.slideTo(index);
        });
    });

    // Compute positions on load & resize
    window.addEventListener('load', () => {
        computeDotCenters();
        snapMarkerToIndex(0);
    });
    window.addEventListener('resize', () => {
        computeDotCenters();
        snapMarkerToIndex(swiper.realIndex);
    });
});
