// Attach the session CSRF token to every same-origin mutating fetch request.
// Loaded before app.js, and used by the pages that embed their own fetch calls.
(function () {
  var meta = document.querySelector('meta[name="csrf-token"]');
  if (!meta) return;

  var token = meta.getAttribute('content') || '';
  if (!token) return;

  var nativeFetch = window.fetch.bind(window);

  window.fetch = function (input, init) {
    init = init || {};

    try {
      // Only plain URL calls are patched; Request objects are passed through.
      var url = typeof input === 'string' ? input : '';
      if (url) {
        var method = String(init.method || 'GET').toUpperCase();
        var sameOrigin = !/^[a-z]+:\/\//i.test(url) || url.indexOf(location.origin) === 0;

        if (sameOrigin && method !== 'GET' && method !== 'HEAD' && method !== 'OPTIONS') {
          var headers = new Headers(init.headers || {});
          headers.set('X-CSRF-Token', token);
          init = Object.assign({}, init, { headers: headers });
        }
      }
    } catch (e) {
      // Never block a request because of the wrapper itself.
    }

    return nativeFetch(input, init);
  };
})();
