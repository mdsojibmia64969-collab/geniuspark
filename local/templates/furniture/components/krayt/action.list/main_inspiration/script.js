
BX.ready(function(){
    var options = {
        root: null,
        rootMargin: '0px',
        threshold: 0.5
    }
    var callback = function(entries, observer) {

        let ent = entries[0];
        if (ent.isIntersecting) {
            const lazyImg = ent.target
            if(lazyImg.querySelector('template'))
            {
                var node = document.importNode(lazyImg.querySelector('template').content, true);
               lazyImg.appendChild(node);
            }
            observer.unobserve(lazyImg)
        }
    };
    var observer = new IntersectionObserver(callback, options);

    var target = document.querySelector('#section-main-action');
    observer.observe(target);
});