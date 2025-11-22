function nextSlide(btn) {
    const slideshow = btn.parentElement;
    const imgs = slideshow.querySelectorAll('img');
    let current = slideshow.querySelector('img.active');
    let index = Array.from(imgs).indexOf(current);
    current.classList.remove('active');
    index = (index + 1) % imgs.length;
    imgs[index].classList.add('active');
}

function prevSlide(btn) {
    const slideshow = btn.parentElement;
    const imgs = slideshow.querySelectorAll('img');
    let current = slideshow.querySelector('img.active');
    let index = Array.from(imgs).indexOf(current);
    current.classList.remove('active');
    index = (index - 1 + imgs.length) % imgs.length;
    imgs[index].classList.add('active');
}
