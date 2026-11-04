import registerDropdownStore from "@narsil-ui/alpine/dropdown/dropdown-store";
import type Alpine from "alpinejs";

function registerAlpineStores(alpine: typeof Alpine): void {
  registerDropdownStore(alpine);
}

export default registerAlpineStores;
