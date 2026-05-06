import './bootstrap';

// Bootstrap (ESM)
// https://getbootstrap.com/docs/5.3/
import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

// jQuery globalmente
// https://jquery.com/
import $ from "jquery";
window.$ = $;

import { createPopper } from "@popperjs/core";
window.Popper = createPopper;
