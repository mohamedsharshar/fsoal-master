<div x-data="{
    strength: 0,
    updateStrength() {
        const password = this.$el.closest('form').querySelector('input[name=\'password\']').value;
        let strength = 0;
        
        if (password.length >= 8) strength += 20;
        if (/[A-Z]/.test(password)) strength += 20;
        if (/[a-z]/.test(password)) strength += 20;
        if (/[0-9]/.test(password)) strength += 20;
        if (/[^A-Za-z0-9]/.test(password)) strength += 20;
        
        this.strength = strength;
    }
}" x-init="() => {
    const passwordInput = $el.closest('form').querySelector('input[name=\'password\']');
    passwordInput.addEventListener('input', () => updateStrength());
}">
    <div class="mb-1 text-sm font-medium">قوة كلمة المرور</div>
    <div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
        <div class="h-2.5 rounded-full" 
             :class="{
                 'bg-red-500': strength <= 40,
                 'bg-yellow-500': strength > 40 && strength <= 80,
                 'bg-green-500': strength > 80
             }" 
             :style="'width: ' + strength + '%'"></div>
    </div>
    <div class="text-sm" 
         :class="{
             'text-red-500': strength <= 40,
             'text-yellow-500': strength > 40 && strength <= 80,
             'text-green-500': strength > 80
         }">
        <span x-text="strength == 0 ? 'لم يتم إدخال كلمة مرور' : 
                     strength <= 40 ? 'ضعيفة' : 
                     strength <= 80 ? 'متوسطة' : 'قوية'"></span>
        <span x-show="strength > 0"></span>
    </div>
</div>