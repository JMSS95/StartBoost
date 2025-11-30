document.addEventListener('DOMContentLoaded', () => {
    // Check if Three.js is loaded
    if (typeof THREE === 'undefined') {

        return;
    }

    const container = document.getElementById('globe-container');

    // Scene
    const scene = new THREE.Scene();

    // Camera
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 2; // Initial camera position

    // Renderer
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    container.appendChild(renderer.domElement);

    // Globe Geometry
    const geometry = new THREE.SphereGeometry(1, 64, 64); // Radius 1, high detail

    // Globe Material (black)
    const material = new THREE.MeshBasicMaterial({ color: 0x000000, transparent: true, opacity: 0.8 }); // Black globe, slightly transparent
    const globe = new THREE.Mesh(geometry, material);
    scene.add(globe);

    // Add animated blue lines (simple grid for demonstration)
    const gridHelper = new THREE.GridHelper(2, 20); // Size 2, 20 divisions
    gridHelper.material.color.set(0x0000FF); // Blue color for lines
    gridHelper.rotation.x = Math.PI / 2; // Rotate to align with globe
    scene.add(gridHelper);

    // Animation Loop
    const animate = () => {
        requestAnimationFrame(animate);

        // Rotate the globe
        globe.rotation.y += 0.001;
        globe.rotation.x += 0.0005;

        // Rotate the grid to give a dynamic effect
        gridHelper.rotation.y += 0.0015;
        gridHelper.rotation.x += 0.0008;

        renderer.render(scene, camera);
    };

    animate();

    // Handle window resizing
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    // Optional: Add a light source for better visual if using MeshPhongMaterial later
    // const light = new THREE.DirectionalLight(0xffffff, 1);
    // light.position.set(5, 5, 5).normalize();
    // scene.add(light);
});