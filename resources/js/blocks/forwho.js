// charsi:block slug=forwho version=1 schema=1 sha=f8c6ce06a6a930cb

import Swiper from 'swiper';
import { Navigation } from 'swiper/modules';

import 'swiper/css';

// Slider kafelków .b-forwho: jedna inicjalizacja na blok, bez zmiennych globalnych.
document.querySelectorAll('.b-forwho').forEach((block) => {
  if (block.dataset.initialized) return;
  block.dataset.initialized = 'true';

  const slider = block.querySelector('.forwho-swiper');
  if (!slider) return;

  new Swiper(slider, {
    modules: [Navigation],
    grabCursor: true,
    slidesPerView: 'auto',
    spaceBetween: 32,
    navigation: {
      prevEl: block.querySelector('.__prev'),
      nextEl: block.querySelector('.__next'),
    },
  });
});
