document.addEventListener("DOMContentLoaded", function() {
    let slideIndex = 0, slides = [], points = [], texteDescriptif;
    const sliderContainer = document.getElementById('slider');

    // Fetch XML
    fetch('data.xml')
    .then(res => res.text())
    .then(str => (new DOMParser()).parseFromString(str, "text/xml"))
    .then(xml => {
        const slideNodes = Array.from(xml.querySelectorAll("slide"));

        // Créer uniquement la première slide et précharger la suivante
        slideNodes.slice(0, 2).forEach((slide, i) => {
            createSlide(slide, i);
        });

        initSlider(slideNodes);
    })
    .catch(err => console.error('Slider XML error:', err));

    function createSlide(slide, i) {
        const div = document.createElement("div");
        div.className = "slide" + (i === 0 ? " active" : "");

        const imgSrc = slide.querySelector("image").getAttribute("src");
        const desc = slide.querySelector("description").textContent;

        const picture = document.createElement('picture');
        const source = document.createElement('source');
        const imgEl = document.createElement('img');

        const srcBase = imgSrc.replace(/\.(webp|jpg|png)$/i, '');
        const srcsetCandidates = `${srcBase}-400.webp 400w, ${srcBase}-800.webp 800w, ${srcBase}-1200.webp 1200w`;
        const sizesAttr = `(max-width:480px) 480px, (max-width:768px) 768px, 1200px`;

        imgEl.width = 1200; imgEl.height = 500;
        imgEl.alt = desc; imgEl.decoding = 'async';
        imgEl.sizes = sizesAttr;

        if(i === 0){
            const webpSrc = imgSrc.replace(/\.(jpg|png)$/, '.webp');
            source.srcset = webpSrc || imgSrc;
            source.type = 'image/webp';
            imgEl.src = webpSrc || imgSrc;
            imgEl.srcset = srcsetCandidates;
            imgEl.loading = 'eager';
            imgEl.fetchpriority = 'high';
        } else {
            source.setAttribute('data-srcset', srcsetCandidates);
            source.type = 'image/webp';
            imgEl.setAttribute('data-src', imgSrc);
            imgEl.setAttribute('data-srcset', srcsetCandidates);
            imgEl.loading = 'lazy';
        }

        picture.appendChild(source);
        picture.appendChild(imgEl);
        div.appendChild(picture);

        const p = document.createElement("p");
        p.className = "texteDescriptif";
        p.textContent = desc;
        div.appendChild(p);

        sliderContainer.appendChild(div);
    }

    function initSlider(slideNodes) {
        slides = Array.from(document.getElementsByClassName("slide"));
        if(slides.length === 0) return;

        texteDescriptif = document.querySelector(".Descriptif .texteDescriptif");
        texteDescriptif.innerText = slides[slideIndex].querySelector("p").innerText;

        const carousel = document.getElementById("carouselPoint");
        slides.forEach((_, i) => {
            const span = document.createElement("span");
            span.addEventListener("click", () => showSlide(i, slideNodes));
            carousel.appendChild(span);
            points.push(span);
        });
        points[slideIndex].classList.add("active");

        // Lazy load futur slides
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    lazyLoad(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: "200px" });

        slides.forEach(slide => observer.observe(slide));

        // Auto rotation
        setInterval(() => showSlide((slideIndex + 1) % slideNodes.length, slideNodes), 5900);
    }

    function showSlide(n, slideNodes) {
        slides[slideIndex].classList.remove("active");
        points[slideIndex]?.classList.remove("active");

        slideIndex = n;

        // Créer la slide si elle n'existe pas encore
        if(!slides[slideIndex]) createSlide(slideNodes[slideIndex], slideIndex);

        slides = Array.from(document.getElementsByClassName("slide"));
        slides[slideIndex].classList.add("active");
        points[slideIndex]?.classList.add("active");

        texteDescriptif.innerText = slides[slideIndex].querySelector("p").innerText;

        // Lazy load next slide
        lazyLoad(slides[(slideIndex + 1) % slides.length]);
    }

    function lazyLoad(slide) {
        if(!slide) return;
        const img = slide.querySelector("img");
        const picture = slide.querySelector("picture");
        if(img && img.getAttribute('data-src') && !img.src){
            const preloadImg = new Image();
            preloadImg.onload = function(){
                if(picture){
                    picture.querySelectorAll('source').forEach(s => {
                        const ds = s.getAttribute('data-srcset');
                        if(ds) s.srcset = ds;
                    });
                }
                img.src = img.getAttribute('data-src');
                img.srcset = img.getAttribute('data-srcset');
            }
            preloadImg.src = img.getAttribute('data-src');
        }
    }
});
