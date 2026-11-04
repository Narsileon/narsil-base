import Cropper from "cropperjs";
import "cropperjs/dist/cropper.css";

export type Crop = {
  x: number;
  y: number;
  width: number;
  height: number;
};

function cropperEditor() {
  return {
    aspectRatio: "free",
    cropper: null as Cropper | null,
    dialogId: `image-crop-${crypto.randomUUID()}`,
    imageName: "",
    ready: false,
    openEditor: function (src: string, crop: Crop | null = null, fileName: string = ""): void {
      this.destroyCropper();

      this.imageName =
        fileName ||
        decodeURIComponent(new URL(src, document.baseURI).pathname.split("/").pop() ?? "");

      this.aspectRatio = "free";

      requestAnimationFrame(() => {
        const dialog = document.getElementById(this.dialogId);
        const image = dialog?.querySelector("img");

        if (image instanceof HTMLImageElement) {
          image.src = src;

          this.cropper = new Cropper(image, {
            autoCropArea: 1,
            viewMode: 1,
            ready: () => {
              this.ready = true;

              if (crop && this.cropper) {
                const info = this.cropper.getImageData();

                this.cropper.setData({
                  x: crop.x * info.naturalWidth,
                  y: crop.y * info.naturalHeight,
                  width: crop.width * info.naturalWidth,
                  height: crop.height * info.naturalHeight,
                });
              }
            },
          });
        }
      });
    },

    applyCrop: function (): void {
      if (this.cropper && this.ready) {
        const data = this.cropper.getData();
        const image = this.cropper.getImageData();
        const x = Math.max(0, Math.min(1, data.x / image.naturalWidth));
        const y = Math.max(0, Math.min(1, data.y / image.naturalHeight));

        document.getElementById(this.dialogId)?.dispatchEvent(
          new CustomEvent("image-crop-apply", {
            bubbles: true,
            detail: {
              canvas: this.cropper.getCroppedCanvas({
                imageSmoothingQuality: "high",
              }),
              crop: {
                x: x,
                y: y,
                width: Math.min(1 - x, data.width / image.naturalWidth),
                height: Math.min(1 - y, data.height / image.naturalHeight),
              },
            },
          }),
        );
      }
    },

    setAspectRatio: function (value: string): void {
      let ratio = NaN;

      if (value !== "free") {
        ratio = Number(value);
      }

      if (this.ready && (value === "free" || (Number.isFinite(ratio) && ratio > 0))) {
        this.aspectRatio = value;
        this.cropper?.setAspectRatio(ratio);
      }
    },

    zoomCrop: function (amount: number): void {
      if (this.ready) {
        this.cropper?.zoom(amount);
      }
    },

    rotateCrop: function (): void {
      if (this.ready) {
        this.cropper?.rotate(90);
      }
    },

    flipCrop: function (): void {
      if (this.ready && this.cropper) {
        this.cropper.scaleX(-this.cropper.getData().scaleX);
      }
    },

    flipVerticalCrop: function (): void {
      if (this.ready && this.cropper) {
        this.cropper.scaleY(-this.cropper.getData().scaleY);
      }
    },

    resetCrop: function (): void {
      if (this.ready && this.cropper) {
        this.setAspectRatio("free");
        this.cropper.reset();
      }
    },

    destroyCropper: function (): void {
      this.cropper?.destroy();
      this.cropper = null;
      this.ready = false;
    },

    destroy: function (): void {
      this.destroyCropper();
    },
  };
}

export default cropperEditor;
