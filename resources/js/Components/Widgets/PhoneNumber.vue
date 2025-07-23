<template>
  <div class="w-full country-code-select-input">
    <input
        id="phone"
        ref="phoneInput"
        type="text"
        class="phone-number-input p-0 w-full bg-white border border-slate-300 rounded-xl text-sm shadow-sm placeholder-slate-400
            focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500
            disabled:bg-slate-50 disabled:text-slate-500 disabled:border-slate-200 disabled:shadow-none
            invalid:border-sky-500 invalid:text-sky-600
            focus:invalid:border-sky-500 focus:invalid:ring-sky-500"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import intlTelInput from 'intl-tel-input';
import "intl-tel-input/build/css/intlTelInput.css";

const emit = defineEmits(["update:modelValue"]);

const props = defineProps({
  modelValue: {
    type: String,
    required: true,
  },
  isEditing: {
    type: Boolean,
    default: false,
  },
});

const phoneInput = ref(null);
let itiInstance;

const initializeIntlTelInput = () => {
  itiInstance = intlTelInput(phoneInput.value, {
    initialCountry: 'auto',
    geoIpLookup: (callback) => {
      fetch('https://ipinfo.io/json')
          .then((res) => res.json())
          .then((data) => callback(data.country))
          .catch(() => callback('us'));
    },
    utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js',
  });

  if (props.isEditing && props.modelValue) {
    itiInstance.setNumber(props.modelValue);
  }

  phoneInput.value.addEventListener('input', handleInputChange);
  phoneInput.value.addEventListener('countrychange', handleCountryChange);
};

const handleInputChange = (event) => {
  if (event.target !== phoneInput.value) {
    return;
  }

  const rawNumber = phoneInput.value.value.trim();
  const selectedCountry = itiInstance.getSelectedCountryData();
  const dialCode = `+${selectedCountry.dialCode}`;
  const hasDialCode = rawNumber.startsWith(dialCode);
  const fullNumber = hasDialCode ? rawNumber : `${dialCode}${rawNumber.replace(/^0+/, '')}`;

  emit("update:modelValue", fullNumber);
};

const handleCountryChange = () => {
  const rawNumber = phoneInput.value.value.trim();
  const selectedCountry = itiInstance.getSelectedCountryData();
  const dialCode = `+${selectedCountry.dialCode}`;
  const hasDialCode = rawNumber.startsWith(dialCode);
  const fullNumber = hasDialCode ? rawNumber : `${dialCode}${rawNumber.replace(/^0+/, '')}`;

  emit("update:modelValue", fullNumber);
};

onMounted(() => {
  if (!phoneInput.value) {
    console.error("Phone input not initialized properly.");
    return;
  }
  initializeIntlTelInput();
});
</script>

<style>
.phone-number-input {
  height: 38px !important;
}

.country-code-select-input {
  padding: 0 !important;
  border: none !important;
}

.iti--allow-dropdown {
  width: 100% !important;
}

.iti__country-list {
  overflow-y: scroll;
  scroll-behavior: smooth;
  scrollbar-width: thin;
}

.iti__country-list::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 6px;
}

.iti__country-list::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 6px;
}

.iti__country-list::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>
