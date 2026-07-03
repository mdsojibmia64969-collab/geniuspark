const dropAreaSelector = '.ec-comment-upload-drop-area';
window.addEventListener("DOMContentLoaded", (event) => {
    const dropArea = document.querySelector(dropAreaSelector);
    if (dropArea) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, ecCommentPreventDefaults, false)
            document.body.addEventListener(eventName, ecCommentPreventDefaults, false)
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, ecCommentHighlight, false)
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, ecCommentUnhighlight, false)
        });

        dropArea.addEventListener('drop', ecCommentHandleDrop, false);
    }
});

function ecCommentUploadFormHandler(files, i) {
    const alertVideo = document.querySelector('.error-video');
    if (alertVideo) {
        alertVideo.style = '';
    }

    let needUpdate = false;
    for (let file of Object.values(files)) {
        const hash = btoa(unescape(encodeURIComponent(file.name + file.size)));
        file.hash = hash;

        if (Array.from(window.ecCommentFormData.keys()).length < 10) {
            window.ecCommentFormData.append('files['+hash+']', file);
            needUpdate = true;
        }
    }

    if (needUpdate) {
        ecCommentUpdateList();
    }
}

function ecCommentUpdateList() {
    const list = document.querySelector('.ec-drop-area-items');

    //
    const addToList = (file, entry, formKey, reader = undefined) => {
        if (! file || typeof file !== 'object') {
            console.log('no file', file);
            return;
        }

        const fileType = file.type ? file.type.split('/')[0] : 'any';

        const anyElementToList = () => {
            const anyElement = document.createElement('div');
            anyElement.className = 'no-preview';
            entry.appendChild(anyElement);
        }

        switch (fileType) {
            case 'image':
                if (reader) {
                    const img = document.createElement('img');
                    img.src = reader.result;
                    entry.appendChild(img);
                } else {
                    anyElementToList();
                }
                break;
            case 'video':
                if (reader) {
                    const video = document.createElement('video');
                    const source = document.createElement('source');

                    video.muted = 'muted';
                    video.playsinline = 'playsinline';
                    video.preload = 'metadata';

                    source.src = reader.result;

                    video.appendChild(source);
                    entry.appendChild(video);
                } else {
                    anyElementToList();
                }
                break;

            default:
                anyElementToList();
                break;
        }

        const removeInList = document.createElement('div');
        removeInList.className = 'remove';
        removeInList.onclick = () => {
            window.ecCommentFormData.delete(formKey);
            entry.remove();
            list.style.display = document.querySelectorAll('.ec-drop-area-items > li').length ? 'flex' : 'none';
        };

        entry.appendChild(removeInList);

        list.appendChild(entry);
    }

    //
    if (list) {
        list.innerHTML = '';
        for (const [formKey, file] of window.ecCommentFormData) {
            const entry = document.createElement('li');
            entry.className = 'ec-drop-area-item';
            entry.dataset['hash'] = file.hash;

            try {

                const reader = new FileReader();
                reader.readAsDataURL(file);

                reader.onloadend = () => {
                    addToList(file, entry, formKey, reader);
                }

            } catch (e) {
                addToList(file, entry, formKey);
            }

        }

        setTimeout(function() {
            list.style.display = document.querySelectorAll('.ec-drop-area-items > li').length ? 'flex' : 'none';
        }, 100);
    }
}

function ecCommentHighlight(e) {
    const dropArea = document.querySelector(dropAreaSelector);
    if (dropArea) {
        dropArea.classList.add('active');
    }
}

function ecCommentUnhighlight(e) {
    const dropArea = document.querySelector(dropAreaSelector);
    if (dropArea) {
        dropArea.classList.remove('active');
    }
}

function ecCommentHandleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    ecCommentUploadFormHandler(files)
}

function ecCommentPreventDefaults (e) {
    e.preventDefault()
    e.stopPropagation()
}