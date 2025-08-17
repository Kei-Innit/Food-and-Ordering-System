<!-- Text Size Control Panel -->
<div id="text-size-panel" class="no-print">
  <div style="font-weight: bold; margin-bottom: 3px;">Saiz tulisan</div>
  <button onclick="changeTextSize(1)">+</button>
  <button onclick="changeTextSize(-1)">−</button>
  <button onclick="resetTextSize()">Reset</button>
</div>

<style>
  #text-size-panel {
    all: initial; /* <-- bypass other tag styling */
    position: fixed !important;
    top: 100px;
    left: 5px;
    background: #ffffff;
    padding: 10px 8px;
    border-radius: 8px;
    box-shadow: 0 2px 0.3px rgb(255, 0, 0);
    z-index: 9999;
    width: clamp(50px, 5vw, 52px);
    text-align: center;
    font-family: sans-serif;
    font-size: clamp(0.9rem, 1.2vw, 1rem);
    word-break: break-word;
    line-height: 1.2;
  }

  #text-size-panel button {
    display: block;
    margin: 5px auto;
    width: 90%;
    height: 35px;
    font-size: clamp(0.8rem, 1.1vw, 0.95rem);
    cursor: pointer;
  }
</style>

<script>
  const minSize = 10;
  const maxSize = 30;

  // Default font sizes per category
  const defaultSizes = {
    'resizable-large': 16,
    'resizable-small': 14,
    'resizable-text': 20 // general fallback
  };

  // Determine the default size based on class
  function getDefaultSize(el) {
    if (el.classList.contains('resizable-large')) return defaultSizes['resizable-large'];
    if (el.classList.contains('resizable-small')) return defaultSizes['resizable-small'];
    return defaultSizes['resizable-text'];
  }

  // Increase or decrease text size
  function changeTextSize(direction) {
    document.querySelectorAll('.resizable-text').forEach(el => {
      const currentSize = parseFloat(window.getComputedStyle(el).fontSize);
      let newSize = currentSize + direction * 2;
      newSize = Math.max(minSize, Math.min(maxSize, newSize));
      el.style.fontSize = `${newSize}px`;
    });
  }

  // Reset text size to element-specific default
  function resetTextSize() {
    document.querySelectorAll('.resizable-text').forEach(el => {
      const baseSize = getDefaultSize(el);
      el.style.fontSize = `${baseSize}px`;
    });
  }
</script>


<!--   const defaultSizes = {
  'resizable-large': 20,
  'resizable-medium': 18,
  'resizable-small': 16,
  'resizable-text': 18
};

function getDefaultSize(el) {
  if (el.classList.contains('resizable-large')) return defaultSizes['resizable-large'];
  if (el.classList.contains('resizable-medium')) return defaultSizes['resizable-medium'];
  if (el.classList.contains('resizable-small')) return defaultSizes['resizable-small'];
  return defaultSizes['resizable-text'];
}

Adding new size configuration ^^^
  }); -->