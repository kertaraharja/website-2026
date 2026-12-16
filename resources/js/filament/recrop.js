import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

// Exposed globally so the plain Alpine component in
// resources/views/filament/forms/recrop-button.blade.php can do
// `new window.Cropper(...)` without needing its own module graph — this file
// is the only thing that imports the (fairly heavy) cropperjs library, and is
// only loaded on Filament admin pages (see AdminPanelProvider's asset
// registration), never on the public site.
window.Cropper = Cropper;
