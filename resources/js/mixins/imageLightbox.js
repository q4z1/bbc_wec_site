// Only award images and explicitly grouped images (e.g. manual screenshots)
// open in the lightbox; everything else (logos, banners, linked images)
// keeps its normal click behaviour. Images inside a link are never zoomed,
// so the link still works.
const ZOOMABLE = 'img[src*="/storage/awards/"], img[data-lightbox-group]';

export default {
  data() {
    return {
      lightboxVisible: false,
      lightboxUrls: [],
      lightboxIndex: 0,
    };
  },
  methods: {
    onContentClick(e) {
      const target = e.target;
      if (!target || target.tagName !== 'IMG' || !target.matches(ZOOMABLE) || target.closest('a')) {
        return;
      }
      const container = e.currentTarget;
      const group = target.getAttribute('data-lightbox-group');
      const selector = group
        ? `img[data-lightbox-group="${group}"]`
        : 'img[src*="/storage/awards/"]:not([data-lightbox-group])';
      const imgs = Array.from(container.querySelectorAll(selector)).filter((img) => !img.closest('a'));
      this.lightboxUrls = imgs.map((img) => img.src);
      this.lightboxIndex = imgs.indexOf(target);
      this.lightboxVisible = true;
    },
    closeLightbox() {
      this.lightboxVisible = false;
    },
  },
};
