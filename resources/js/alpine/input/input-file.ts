import cropperEditor from "@narsil-ui/alpine/cropper";
import type Alpine from "alpinejs";

function registerFileInput(alpine: typeof Alpine): void {
  alpine.data(
    "narsilFileInput",
    (
      initialUrl: string = "",
      initialName: string = "",
      editable: boolean = false,
    ) => ({
      ...cropperEditor(),
      fileName: initialName,
      preview: initialUrl,
      processing: false,
      get canEdit(): boolean {
        return editable && Boolean(this.preview);
      },

      setFile: function (file: File | undefined): void {
        if (file) {
          this.revokePreview();
          this.fileName = file.name;
          this.preview = "";

          if (file.type.startsWith("image/")) {
            this.preview = URL.createObjectURL(file);
          }
        }
      },

      dropFile: function (files: FileList): void {
        if (files.length) {
          this.syncInput(files[0]);
        }
      },

      clearFile: function (): void {
        this.revokePreview();
        this.fileName = "";
        this.preview = "";
        this.syncInput();
      },

      openCropper: function (): void {
        if (this.canEdit) {
          this.openEditor(this.preview, null, this.fileName);
        }
      },

      saveImage: async function (canvas: HTMLCanvasElement): Promise<void> {
        this.processing = true;

        try {
          const mime = "image/webp";
          const blob = await new Promise<Blob>((resolve, reject) => {
            canvas.toBlob(
              (result) => {
                if (result) {
                  resolve(result);
                } else {
                  reject(new Error("The edited image could not be exported."));
                }
              },
              mime,
              0.92,
            );
          });

          const file = new File(
            [blob],
            this.fileName.replace(/\.[^.]+$/, ".webp"),
            {
              type: blob.type,
              lastModified: Date.now(),
            },
          );

          this.syncInput(file);
        } finally {
          this.processing = false;
        }
      },

      revokePreview: function (): void {
        if (this.preview.startsWith("blob:")) {
          URL.revokeObjectURL(this.preview);
        }
      },

      syncInput: function (file?: File): void {
        const input = this.$refs.input as HTMLInputElement;
        if (file) {
          const transfer = new DataTransfer();

          transfer.items.add(file);
          input.files = transfer.files;
        } else {
          input.value = "";
        }

        input.dispatchEvent(new Event("change", { bubbles: true }));
      },

      destroy: function (): void {
        this.destroyCropper();
        this.revokePreview();
      },
    }),
  );
}

export default registerFileInput;
