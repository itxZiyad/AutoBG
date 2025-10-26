<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>AI Background Remover - Remove Image Backgrounds Instantly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .drag-active {
            border-color: #3b82f6 !important;
            background-color: #dbeafe !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
    <div x-data="backgroundRemover()" x-cloak class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-gray-800 mb-4">
                AI Background Remover
            </h1>
            <p class="text-gray-600 text-lg">
                Remove image backgrounds instantly using AI - No login required
            </p>
        </div>

        <!-- Alert Messages -->
        <div x-show="alert.show" 
             x-transition
             :class="alert.type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'"
             class="border px-4 py-3 rounded-lg mb-6 relative" 
             role="alert">
            <span class="block sm:inline" x-text="alert.message"></span>
            <button @click="alert.show = false" class="absolute top-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </button>
        </div>

        <!-- Upload Section -->
        <div x-show="!processing && !result.processed" class="max-w-2xl mx-auto">
            <div @drop.prevent="handleDrop($event)"
                 @dragover.prevent="dragActive = true"
                 @dragleave.prevent="dragActive = false"
                 :class="dragActive ? 'drag-active' : ''"
                 class="border-4 border-dashed border-gray-300 rounded-2xl p-12 text-center transition-all duration-200 bg-white shadow-lg hover:shadow-xl">
                
                <input type="file" 
                       id="fileInput" 
                       @change="handleFileSelect($event)" 
                       accept="image/jpeg,image/png,image/jpg"
                       class="hidden">
                
                <div class="mb-6">
                    <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-semibold text-gray-700 mb-2">
                    Drop your image here
                </h3>
                <p class="text-gray-500 mb-6">or</p>
                
                <label for="fileInput" class="inline-block bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold px-8 py-3 rounded-lg cursor-pointer hover:from-blue-600 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                    Choose Image
                </label>
                
                <p class="text-sm text-gray-500 mt-4">
                    Supports: JPG, PNG (Max 10MB)
                </p>

                <div x-show="selectedFile" class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-gray-700">
                        <span class="font-semibold">Selected:</span> 
                        <span x-text="selectedFile?.name"></span>
                    </p>
                    <button @click="uploadImage()" 
                            class="mt-4 bg-green-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-600 transition-all duration-200 shadow-md hover:shadow-lg">
                        ✨ Remove Background
                    </button>
                </div>
            </div>
        </div>

        <!-- Processing Section -->
        <div x-show="processing" class="max-w-2xl mx-auto text-center">
            <div class="bg-white rounded-2xl p-12 shadow-lg">
                <div class="mb-6">
                    <div class="animate-spin rounded-full h-24 w-24 border-b-4 border-blue-500 mx-auto"></div>
                </div>
                <h3 class="text-2xl font-semibold text-gray-700 mb-2">
                    Processing Your Image...
                </h3>
                <p class="text-gray-500">
                    Our AI is removing the background. This may take a few seconds.
                </p>
                <div class="mt-6">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full animate-pulse" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Result Section -->
        <div x-show="result.processed" class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl p-4 md:p-8 shadow-lg">
                <div class="text-center mb-4 md:mb-6">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                        ✅ Background Removed Successfully!
                    </h3>
                    <p class="text-xs md:text-sm text-gray-600"
                       x-show="result.api && !String(result.api).toLowerCase().includes('remove.bg')"
                       x-text="'Processed via ' + result.api"></p>
                </div>

                <!-- Edited Image Only -->
                <div class="mb-6 flex justify-center">
                    <div class="w-full max-w-2xl">
                        <h4 class="text-lg font-semibold text-gray-700 mb-3 text-center">With New Background</h4>
                        <div class="border-4 border-gray-200 rounded-lg overflow-hidden shadow-md relative mx-auto" style="max-width: 100%;">
                            <canvas id="previewCanvas" class="w-full h-auto" style="max-width: 100%; height: auto; display: block;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Background Customization Options -->
                <div class="mb-4 md:mb-6 bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl p-4 md:p-6">
                    <h4 class="text-lg md:text-xl font-bold text-gray-800 mb-3 md:mb-4 text-center">🎨 Customize Background</h4>
                    
                    <!-- Background Type Selector -->
                    <div class="flex flex-wrap justify-center gap-2 md:gap-3 mb-4 md:mb-6">
                        <button @click="bgType = 'transparent'" 
                                :class="bgType === 'transparent' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700'"
                                class="px-4 md:px-6 py-2 rounded-lg text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition-all">
                            Transparent
                        </button>
                        <button @click="bgType = 'solid'" 
                                :class="bgType === 'solid' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700'"
                                class="px-4 md:px-6 py-2 rounded-lg text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition-all">
                            Solid Color
                        </button>
                        <button @click="bgType = 'gradient'" 
                                :class="bgType === 'gradient' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700'"
                                class="px-4 md:px-6 py-2 rounded-lg text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition-all">
                            Gradient
                        </button>
                        <button @click="bgType = 'professional'" 
                                :class="bgType === 'professional' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700'"
                                class="px-4 md:px-6 py-2 rounded-lg text-sm md:text-base font-semibold shadow-md hover:shadow-lg transition-all">
                            Professional
                        </button>
                    </div>

                    <!-- Solid Color Options -->
                    <div x-show="bgType === 'solid'" class="space-y-4">
                        <p class="text-center text-gray-600 font-semibold mb-3">Choose a solid color:</p>
                        <div class="flex flex-wrap justify-center gap-3">
                            <button @click="applyBackground('#FFFFFF')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #FFFFFF;" title="White"></button>
                            <button @click="applyBackground('#000000')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #000000;" title="Black"></button>
                            <button @click="applyBackground('#3B82F6')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #3B82F6;" title="Blue"></button>
                            <button @click="applyBackground('#EF4444')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #EF4444;" title="Red"></button>
                            <button @click="applyBackground('#10B981')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #10B981;" title="Green"></button>
                            <button @click="applyBackground('#F59E0B')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #F59E0B;" title="Orange"></button>
                            <button @click="applyBackground('#8B5CF6')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #8B5CF6;" title="Purple"></button>
                            <button @click="applyBackground('#EC4899')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #EC4899;" title="Pink"></button>
                            <button @click="applyBackground('#06B6D4')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #06B6D4;" title="Cyan"></button>
                            <button @click="applyBackground('#84CC16')" class="w-16 h-16 rounded-lg shadow-md hover:shadow-xl transition-all border-4 border-gray-300" style="background: #84CC16;" title="Lime"></button>
                        </div>
                        <div class="flex justify-center items-center gap-3 mt-4">
                            <label class="text-gray-700 font-semibold">Custom Color:</label>
                            <input type="color" @change="applyBackground($event.target.value)" class="w-20 h-12 rounded-lg cursor-pointer border-2 border-gray-300">
                        </div>
                    </div>

                    <!-- Gradient Options -->
                    <div x-show="bgType === 'gradient'" class="space-y-4">
                        <p class="text-center text-gray-600 font-semibold mb-3">Choose a gradient:</p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <button @click="applyBackground('linear-gradient(135deg, #667eea 0%, #764ba2 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" title="Purple Dream"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #f093fb 0%, #f5576c 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);" title="Pink Sunset"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);" title="Ocean Blue"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);" title="Fresh Mint"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #fa709a 0%, #fee140 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);" title="Warm Flame"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #30cfd0 0%, #330867 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);" title="Night Sky"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);" title="Soft Pastel"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%);" title="Peach"></button>
                        </div>
                    </div>

                    <!-- Professional Backgrounds -->
                    <div x-show="bgType === 'professional'" class="space-y-4">
                        <p class="text-center text-gray-600 font-semibold mb-3">Choose a professional background:</p>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <button @click="applyBackground('linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);" title="Corporate Blue"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #1f2937 0%, #4b5563 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #1f2937 0%, #4b5563 100%);" title="Professional Gray"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);" title="Executive Purple"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #059669 0%, #10b981 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);" title="Business Green"></button>
                            <button @click="applyBackground('#FFFFFF')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all border-2 border-gray-300" style="background: #FFFFFF;" title="Clean White"></button>
                            <button @click="applyBackground('#F3F4F6')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: #F3F4F6;" title="Light Gray"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #0f172a 0%, #1e293b 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);" title="Dark Professional"></button>
                            <button @click="applyBackground('linear-gradient(135deg, #be123c 0%, #e11d48 100%)')" class="h-20 rounded-lg shadow-md hover:shadow-xl transition-all" style="background: linear-gradient(135deg, #be123c 0%, #e11d48 100%);" title="Bold Red"></button>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap justify-center gap-4">
                    <button @click="downloadWithBackground()" 
                            class="bg-gradient-to-r from-green-500 to-teal-600 text-white font-semibold px-8 py-3 rounded-lg hover:from-green-600 hover:to-teal-700 transition-all duration-200 shadow-md hover:shadow-lg inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Image
                    </button>
                    <button @click="reset()" 
                            class="bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold px-8 py-3 rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Upload Another Image
                    </button>
                </div>
            </div>
        </div>

        
    </div>

    <script>
        function backgroundRemover() {
            return {
                selectedFile: null,
                processing: false,
                dragActive: false,
                bgType: 'transparent',
                currentBackground: 'transparent',
                processedImage: null,
                canvas: null,
                ctx: null,
                scale: 1,
                previewMaxW: 500,
                previewMaxH: 400,
                result: {
                    processed: false,
                    original: '',
                    processed: '',
                    api: ''
                },
                alert: {
                    show: false,
                    message: '',
                    type: 'success'
                },

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.validateAndSetFile(file);
                    }
                },

                handleDrop(event) {
                    this.dragActive = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        this.validateAndSetFile(file);
                    }
                },

                validateAndSetFile(file) {
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    const maxSize = 10 * 1024 * 1024; // 10MB

                    if (!validTypes.includes(file.type)) {
                        this.showAlert('Please select a valid image file (JPG or PNG)', 'error');
                        return;
                    }

                    if (file.size > maxSize) {
                        this.showAlert('File size must be less than 10MB', 'error');
                        return;
                    }

                    this.selectedFile = file;
                },

                async uploadImage() {
                    if (!this.selectedFile) {
                        this.showAlert('Please select an image first', 'error');
                        return;
                    }

                    this.processing = true;
                    this.alert.show = false;

                    const formData = new FormData();
                    formData.append('image', this.selectedFile);

                    try {
                        const response = await fetch('/upload', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: formData
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.result = {
                                processed: true,
                                original: data.original_image,
                                processed: data.processed_image,
                                api: data.api_used
                            };
                            this.showAlert(data.message, 'success');
                            
                            // Load the processed image and setup canvas
                            setTimeout(() => this.loadProcessedImage(), 100);
                        } else {
                            this.showAlert(data.message, 'error');
                        }
                    } catch (error) {
                        this.showAlert('Failed to process image. Please try again.', 'error');
                    } finally {
                        this.processing = false;
                    }
                },

                loadProcessedImage() {
                    this.canvas = document.getElementById('previewCanvas');
                    this.ctx = this.canvas.getContext('2d');
                    
                    this.processedImage = new Image();
                    this.processedImage.crossOrigin = 'anonymous';
                    this.processedImage.onload = () => {
                        const w = this.processedImage.width;
                        const h = this.processedImage.height;
                        
                        // Get responsive max width based on screen size
                        const screenWidth = window.innerWidth;
                        let maxW = this.previewMaxW;
                        let maxH = this.previewMaxH;
                        
                        // Adjust for mobile
                        if (screenWidth < 640) {
                            maxW = Math.min(screenWidth - 80, 400);
                            maxH = 300;
                        } else if (screenWidth < 1024) {
                            maxW = Math.min(screenWidth - 100, 600);
                            maxH = 400;
                        }
                        
                        const sx = maxW / w;
                        const sy = maxH / h;
                        this.scale = Math.min(1, sx, sy);
                        this.canvas.width = Math.round(w * this.scale);
                        this.canvas.height = Math.round(h * this.scale);
                        this.applyBackground('transparent');
                    };
                    this.processedImage.src = this.result.processed;
                },

                applyBackground(background) {
                    if (!this.canvas || !this.ctx || !this.processedImage) return;
                    
                    this.currentBackground = background;
                    
                    // Clear canvas
                    this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
                    
                    // Apply background
                    if (background === 'transparent') {
                        // Draw checkered pattern for transparency
                        this.drawCheckeredBackground(this.ctx, this.canvas);
                    } else if (background.startsWith('linear-gradient')) {
                        // Draw gradient background
                        this.drawGradientBackground(this.ctx, this.canvas, background);
                    } else {
                        // Draw solid color background
                        this.ctx.fillStyle = background;
                        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
                    }
                    
                    // Draw the processed image on top
                    this.ctx.drawImage(this.processedImage, 0, 0, this.canvas.width, this.canvas.height);
                },

                drawCheckeredBackground(ctx, canvas) {
                    const squareSize = 20;
                    for (let y = 0; y < canvas.height; y += squareSize) {
                        for (let x = 0; x < canvas.width; x += squareSize) {
                            ctx.fillStyle = ((x / squareSize + y / squareSize) % 2 === 0) ? '#f0f0f0' : '#ffffff';
                            ctx.fillRect(x, y, squareSize, squareSize);
                        }
                    }
                },

                drawGradientBackground(ctx, canvas, gradientString) {
                    // Parse gradient string
                    const match = gradientString.match(/linear-gradient\((\d+)deg,\s*([^,]+)\s+(\d+)%,\s*([^)]+)\s+(\d+)%\)/);
                    if (match) {
                        const angle = parseInt(match[1]);
                        const color1 = match[2].trim();
                        const color2 = match[4].trim();
                        
                        // Convert angle to x,y coordinates
                        const angleRad = (angle - 90) * Math.PI / 180;
                        const x1 = canvas.width / 2 + Math.cos(angleRad) * canvas.width / 2;
                        const y1 = canvas.height / 2 + Math.sin(angleRad) * canvas.height / 2;
                        const x2 = canvas.width / 2 - Math.cos(angleRad) * canvas.width / 2;
                        const y2 = canvas.height / 2 - Math.sin(angleRad) * canvas.height / 2;
                        
                        const gradient = ctx.createLinearGradient(x1, y1, x2, y2);
                        gradient.addColorStop(0, color1);
                        gradient.addColorStop(1, color2);
                        
                        ctx.fillStyle = gradient;
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                    }
                },

                downloadWithBackground() {
                    if (!this.canvas) {
                        // Fallback to original processed image
                        const link = document.createElement('a');
                        link.href = this.result.processed;
                        link.download = 'background-removed-' + Date.now() + '.png';
                        link.click();
                        return;
                    }
                    
                    // Render full-resolution on an offscreen canvas for download
                    const fullCanvas = document.createElement('canvas');
                    fullCanvas.width = this.processedImage.width;
                    fullCanvas.height = this.processedImage.height;
                    const fullCtx = fullCanvas.getContext('2d');

                    // Apply background to full canvas
                    if (this.currentBackground === 'transparent') {
                        this.drawCheckeredBackground(fullCtx, fullCanvas);
                    } else if (String(this.currentBackground).startsWith('linear-gradient')) {
                        this.drawGradientBackground(fullCtx, fullCanvas, this.currentBackground);
                    } else {
                        fullCtx.fillStyle = this.currentBackground;
                        fullCtx.fillRect(0, 0, fullCanvas.width, fullCanvas.height);
                    }

                    // Draw full-size processed image
                    fullCtx.drawImage(this.processedImage, 0, 0);

                    fullCanvas.toBlob((blob) => {
                        const url = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = 'custom-background-' + Date.now() + '.png';
                        link.click();
                        URL.revokeObjectURL(url);
                    }, 'image/png');
                },

                reset() {
                    this.selectedFile = null;
                    this.processing = false;
                    this.bgType = 'transparent';
                    this.currentBackground = 'transparent';
                    this.processedImage = null;
                    this.canvas = null;
                    this.ctx = null;
                    this.result = {
                        processed: false,
                        original: '',
                        processed: '',
                        api: ''
                    };
                    this.alert.show = false;
                    document.getElementById('fileInput').value = '';
                },

                showAlert(message, type = 'success') {
                    this.alert = {
                        show: true,
                        message: message,
                        type: type
                    };
                    
                    setTimeout(() => {
                        this.alert.show = false;
                    }, 5000);
                }
            }
        }
    </script>
</body>
</html>
<?php /**PATH E:\image removing\resources\views/background-remover.blade.php ENDPATH**/ ?>