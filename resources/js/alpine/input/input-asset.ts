import cropperEditor, { type Crop } from "@narsil-ui/alpine/cropper";
import type Alpine from "alpinejs";

type AssetOption = {
  value: string;
  imageUrl: string | null;
};

type SavedCrop = {
  asset: string;
  crop: Crop;
};

function registerCropper(alpine: typeof Alpine): void {
  alpine.data(
    "narsilCropper",
    (
      options: AssetOption[],
      initial: string,
      translatable: boolean,
      locale: string,
      savedCrops: Record<string, SavedCrop>,
      cropTitle: string,
    ) => ({
      ...cropperEditor(),
      asset: initial,
      images: Object.fromEntries(
        options
          .filter((option) => option.imageUrl)
          .map((option) => [option.value, option.imageUrl]),
      ),
      cropTitle: cropTitle,
      crops: { ...savedCrops },
      isTranslatable: translatable,
      language: locale,
      get available(): boolean {
        return Boolean(this.images[this.asset]);
      },

      get inLivewireForm(): boolean {
        return this.$root.closest("[data-livewire-form-prefix]") !== null;
      },

      assetChanged: function (value: string, option?: AssetOption): void {
        if (option?.imageUrl) {
          this.images[value] = option.imageUrl;
        }
        if (value !== this.asset) {
          delete this.crops[this.language];
        }

        this.asset = value;
      },

      languageChanged: function (language: string): void {
        if (translatable && language !== this.language) {
          this.language = language;

          this.asset = String(
            (this.$data as { translationValues?: Record<string, string> })
              .translationValues?.[language] ?? "",
          );
        }
      },

      openCropper: function (): void {
        if (this.available) {
          const saved = this.crops[this.language];
          let crop: Crop | null = null;

          if (saved?.asset === this.asset) {
            crop = saved.crop;
          }

          this.openEditor(this.images[this.asset] as string, crop);
        }
      },

      saveCrop: function (crop: Crop): void {
        this.crops[this.language] = { asset: this.asset, crop: crop };
      },
    }),
  );
}

export default registerCropper;
