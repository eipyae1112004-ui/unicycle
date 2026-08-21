document.addEventListener('DOMContentLoaded', () => {
    const bookmarks = document.querySelectorAll('.bookmark');
    const formSections = document.querySelectorAll('.form-section');
    const content = document.querySelector('.content');

    // Function to update the background color based on the active section
    const updateBackgroundColor = (category) => {
        if (category === 'personal') {
         //   content.style.backgroundColor = '#d0e4f7';
        } else if (category === 'school') {
           // content.style.backgroundColor = '#c2e8ce';
        } else if (category === 'contact') {
           // content.style.backgroundColor = '#cbc3e3';
        }
    };

    // Set initial background color based on the initially active section
    const initialActiveBookmark = document.querySelector('.bookmark.active');
    if (initialActiveBookmark) {
        const initialCategory = initialActiveBookmark.getAttribute('data-category');
        updateBackgroundColor(initialCategory);
    }

    bookmarks.forEach(bookmark => {
        bookmark.addEventListener('click', () => {
            // Remove active class from all bookmarks
            bookmarks.forEach(bm => bm.classList.remove('active'));
            // Add active class to clicked bookmark
            bookmark.classList.add('active');

            // Get category from clicked bookmark
            const category = bookmark.getAttribute('data-category');
            // Show the corresponding form section, hide others, and adjust their height
            formSections.forEach(section => {
                if (section.id === category) {
                    section.classList.add('active');
                    section.style.height = 'auto'; // Expand the selected section
                } else {
                    section.classList.remove('active');
                    section.style.height = '0'; // Collapse other sections
                }
            });

            // Update the background color of the content
            updateBackgroundColor(category);
        });
        
    });
});


document.getElementById('fileInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profileImage').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('fileButton').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

document.getElementById('cameraButton').addEventListener('click', function() {
    const existingVideo = document.getElementById('videoPreview');
    const existingTakePhotoButton = document.getElementById('takePhotoButton');
    const existingCancelButton = document.getElementById('cancelButton');

    if (existingVideo) existingVideo.remove();
    if (existingTakePhotoButton) existingTakePhotoButton.remove();
    if (existingCancelButton) existingCancelButton.remove();
    
    const constraints = { video: true };
    navigator.mediaDevices.getUserMedia(constraints).then((stream) => {
        const video = document.createElement('video');
        video.id = 'videoPreview';
        video.srcObject = stream;
        video.play();

        const takePhotoButton = document.createElement('button');
        takePhotoButton.id = 'takePhotoButton';
        takePhotoButton.innerText = 'Capture Photo';
        takePhotoButton.classList.add('btn', 'btn-success', 'mt-2');
        
        const cancelButton = document.createElement('button');
        cancelButton.id = 'cancelButton';
        cancelButton.innerText = 'Cancel';
        cancelButton.classList.add('btn', 'btn-danger', 'mt-2', 'ms-2');
        
        const buttonContainer = document.createElement('div');
        buttonContainer.append(takePhotoButton, cancelButton);

        document.getElementById('cameraButton').parentNode.append(video, buttonContainer);

        takePhotoButton.addEventListener('click', function() {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            document.getElementById('profileImage').src = canvas.toDataURL('image/png');
            stream.getTracks().forEach(track => track.stop());
            video.remove();
            takePhotoButton.remove();
            cancelButton.remove();
        });
        
        cancelButton.addEventListener('click', function() {
            stream.getTracks().forEach(track => track.stop());
            video.remove();
            takePhotoButton.remove();
            cancelButton.remove();
        });
        
    }).catch((err) => {
        console.error('Error accessing camera: ', err);
    });
});

const schools = [
    "School of Architecture &amp; the Built Environment",
    "School of Business",
    "School of Chemical &amp; Life Sciences",
    "School of Computing",
    "School of Electrical &amp; Electronic Engineering",
    "Media, Arts &amp; Design School",
    "School of Mechanical &amp; Aeronautical Engineering",
    "School of Mathematics &amp; Science",
    "Singapore Maritime Academy"
];

const courses = {
    "School of Architecture &amp; the Built Environment": [
        "Architecture",
        "Civil Engineering",
        "Facilities Management",
        "Integrated Events &amp; Project Management",
        "Interior Design",
        "Landscape Architecture"],
    "School of Business": [
        "Accountancy",
        "Banking &amp; Finance",
        "Business Administration",
        "Common Business Programme",
        "Human Resource Management with Psychology"],
    "School of Chemical &amp; Life Sciences": [
        "Applied Chemistry",
        "Biomedical Science",
        "Chemical Engineering",
        "Common Science Programme",
        "Food Science &amp; Technology",
        "Optometry",
        "Perfumery &amp; Cosmetic Science"],
    "School of Computing": [
        "Applied AI &amp; Analytics",
        "Common ICT Programme",
        "Cybersecurity &amp; Digital Forensics",
        "Information Technology"],
    "School of Electrical &amp; Electronic Engineering": [
        "Aerospace Electronics",
        "Computer Engineering",
        "Electrical &amp; Electronic Engineering",
        "Engineering with Business"],
    "Media, Arts &amp; Design School": [
        "Foundry Programme",
        "Animation &amp; Games",
        "Creative Community Engagement With Psychology",
        "Digital Media &amp; Communications",
        "Story &amp; Content Creation",
        "Experience &amp; Product Design",
        "Sound &amp; Music",
        "Visual Communication &amp; Motion Design"],
    "School of Mechanical &amp; Aeronautical Engineering": [
        "Aeronautical Engineering",
        "Mechatronics &amp; Robotics",
        "Mechanical Engineering",
        "Common Engineering Programme"],
    "School of Mathematics &amp; Science": [
        "Polytechnic Foundation Programme"],
    "Singapore Maritime Academy": [
        "Marine Engineering",
        "Maritime Business",
        "Nautical Studies"]
};

const selectSchoolElement = document.getElementById('schools_editpf');
const selectCourseElement = document.getElementById('courses_editpf');
const selectUserTypeElement = document.getElementById('user_type');
const studentYearContainer = document.getElementById('student_year_container');
const alumniYearContainer = document.getElementById('alumni_year_container');
const selectStudentYearElement = document.getElementById('student_year');
const selectAlumniYearElement = document.getElementById('alumni_year');

const preselectedUserType = selectUserTypeElement.value;
const preselectedYearOfStudy = selectStudentYearElement.value;
const preselectedGraduatedYear = selectAlumniYearElement.value;

// Populate schools dropdown
for (let i = 0; i < schools.length; i++) {
    const option = document.createElement('option');
    option.value = schools[i];
    option.innerHTML = schools[i];
    if (schools[i] === preselectedSchool) {
        option.selected = true; 
    }
    selectSchoolElement.appendChild(option);
}

// Function to populate courses dropdown
function populateCourses(school) {
    const relatedCourses = courses[school];
    selectCourseElement.innerHTML = '';
    
    if (relatedCourses) {
        for (let i = 0; i < relatedCourses.length; i++) {
            const option = document.createElement('option');
            option.value = relatedCourses[i];
            option.innerHTML = relatedCourses[i];
            if (relatedCourses[i] === preselectedCourse) {
                option.selected = true; 
            }
            selectCourseElement.appendChild(option);
        }
    }
}

// Populate courses based on the preselected school
if (preselectedSchool) {
    populateCourses(preselectedSchool);
}

// Add event listener for school dropdown change
selectSchoolElement.addEventListener('change', function() {
    const selectedSchool = selectSchoolElement.value;
    populateCourses(selectedSchool);
});

function populateGraduatedYears(startYear) {
    const currentYear = new Date().getFullYear();
    selectAlumniYearElement.innerHTML = '';

    for (let year = startYear; year <= currentYear; year++) {
        const option = document.createElement('option');
        option.value = year;
        option.innerHTML = year;
        if (year === preselectedGraduatedYear) {
            option.selected = true; 
        }
        selectAlumniYearElement.appendChild(option);
    }
}

populateGraduatedYears(1955);

selectUserTypeElement.addEventListener('change', function() {
    const userType = selectUserTypeElement.value;

    if (userType === 'student') {
        studentYearContainer.style.display = 'block';
        alumniYearContainer.style.display = 'none';
        selectStudentYearElement.value = preselectedYearOfStudy; 
    } else if (userType === 'alumni') {
        studentYearContainer.style.display = 'none';
        alumniYearContainer.style.display = 'block';
        selectAlumniYearElement.value = preselectedGraduatedYear; 
    }
});

if (preselectedUserType) {
    selectUserTypeElement.value = preselectedUserType;
    const event = new Event('change');
    selectUserTypeElement.dispatchEvent(event);
}

inputPhoneNumberElement.addEventListener('input', function(e) {
    const value = e.target.value;
    const newValue = value.replace(/\D/g, '');
    if (value !== newValue) {
        e.target.value = newValue;
        phoneNumberErrorElement.innerHTML = "Please enter only numeric characters.";
    }
    else{
        phoneNumberErrorElement.textContent = "";
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const saveBtn = document.getElementById('saveBtn');
    const form = document.getElementById('edit-profile-form');

    saveBtn.addEventListener('click', function() {
        form.submit();
    });
});