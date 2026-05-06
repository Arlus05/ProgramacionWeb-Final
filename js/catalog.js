document.addEventListener('DOMContentLoaded', function() {
    const scrollIndicator = document.querySelector('.scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollTo({
                top: document.querySelector('.filter-section').offsetTop - 100,
                behavior: 'smooth'
            });
        });
    }

    const brandFilter = document.getElementById('brandFilter');
    const priceFilter = document.getElementById('priceFilter');
    const typeFilter = document.getElementById('typeFilter');
    const filterBtn = document.querySelector('.filter-btn');
    const resetBtn = document.querySelector('.reset-btn');
    const carCards = document.querySelectorAll('.car-card');

    filterBtn.addEventListener('click', function() {
        const selectedBrand = brandFilter.value;
        const selectedPrice = priceFilter.value;
        const selectedType = typeFilter.value;

        carCards.forEach(card => {
            const cardBrand = card.getAttribute('data-brand');
            const cardPrice = parseInt(card.getAttribute('data-price'));
            const cardType = card.getAttribute('data-type');

            const brandMatch = selectedBrand === 'all' || cardBrand === selectedBrand;
            const typeMatch = selectedType === 'all' || cardType === selectedType;
            
            let priceMatch = true;
            if (selectedPrice !== 'all') {
                const [min, max] = selectedPrice.split('-').map(part => {
                    if (part.endsWith('+')) {
                        return parseInt(part);
                    }
                    return part ? parseInt(part) : Infinity;
                });
                
                if (selectedPrice.endsWith('+')) {
                    priceMatch = cardPrice >= min;
                } else {
                    priceMatch = cardPrice >= min && cardPrice <= max;
                }
            }

            if (brandMatch && priceMatch && typeMatch) {
                card.style.display = 'block';
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    });

    resetBtn.addEventListener('click', function() {
        brandFilter.value = 'all';
        priceFilter.value = 'all';
        typeFilter.value = 'all';
        
        carCards.forEach(card => {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
    });

    const quickViewBtns = document.querySelectorAll('.quick-view');
    const modal = document.getElementById('quickViewModal');
    const closeModalBtn = document.querySelector('.close-modal');
    const modalMainImage = document.getElementById('modalMainImage');
    const thumbnails = document.querySelectorAll('.thumbnail');

    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.car-card');
            const title = card.querySelector('.car-title').textContent;
            const year = card.querySelector('.car-year').textContent;
            const mileage = card.querySelector('.car-mileage').textContent;
            const price = card.querySelector('.price').textContent;
            const msrp = card.querySelector('.msrp').textContent;
            const imgSrc = card.querySelector('img').src;

            document.getElementById('modalCarTitle').textContent = title;
            document.querySelector('.modal .car-year').textContent = year;
            document.querySelector('.modal .car-mileage').textContent = mileage;
            document.querySelector('.modal .price').textContent = price;
            document.querySelector('.modal .msrp').textContent = msrp;
            modalMainImage.src = imgSrc;

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    });

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            modalMainImage.src = this.src;
        });
    });

    closeModalBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    });

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    const quoteBtns = document.querySelectorAll('.btn-quote');
    quoteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const card = this.closest('.car-card');
            const title = card.querySelector('.car-title').textContent;
            alert(`Has solicitado una cotización para: ${title}`);
        });
    });

    const modelQuoteBtns = document.querySelectorAll('.model-quote-btn');
    modelQuoteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const model = this.getAttribute('data-model');
            alert(`Has solicitado una cotización para el modelo: ${model}`);
        });
    });
});