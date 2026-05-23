 // Radial Bar Chart
 var radialOptions = {
    series: [44, 55, 67, 83],
    chart: {
        height: 350,
        type: 'radialBar',
    },
    plotOptions: {
        radialBar: {
            dataLabels: {
                name: {
                    fontSize: '22px',
                },
                value: {
                    fontSize: '16px',
                },
                total: {
                    show: true,
                    label: 'Total',
                    formatter: function (w) {
                        return 249; // Custom total value
                    }
                }
            }
        }
    },
    labels: ['Apples', 'Oranges', 'Bananas', 'Berries'],
};

var radialChart = new ApexCharts(document.querySelector("#chart"), radialOptions);
radialChart.render();

// Pie Chart
var pieOptions = {
    series: [44, 55, 13, 43, 22],
    chart: {
        width: 380,
        type: 'pie',
    },
    labels: ['Team A', 'Team B', 'Team C', 'Team D', 'Team E'],
    responsive: [{
        breakpoint: 480,
        options: {
            chart: {
                width: 200
            },
            legend: {
                position: 'bottom'
            }
        }
    }]
};

var pieChart = new ApexCharts(document.querySelector("#pie"), pieOptions);
pieChart.render();

var options = {
    series: [42, 47, 52, 58, 65],
    chart: {
    width: 380,
    height: 300,
    type: 'polarArea'
  },
  labels: ['Rose A', 'Rose B', 'Rose C', 'Rose D', 'Rose E'],
  fill: {
    opacity: 1
  },
  stroke: {
    width: 1,
    colors: undefined
  },
  yaxis: {
    show: false
  },
  legend: {
    position: 'bottom'
  },
  plotOptions: {
    polarArea: {
      rings: {
        strokeWidth: 0
      },
      spokes: {
        strokeWidth: 0
      },
    }
  },
  theme: {
    monochrome: {
      enabled: true,
      shadeTo: 'light',
      shadeIntensity: 0.6
    }
  }
  };

  var piee = new ApexCharts(document.querySelector("#piee"), options);
  piee.render();





  var options = {
    series: [{
    name: 'series1',
    data: [31, 40, 28, 51, 42, 109, 100]
  }, {
    name: 'series2',
    data: [11, 32, 45, 32, 34, 52, 41]
  }],
    chart: {
    height: 350,
    type: 'area'
  },
  dataLabels: {
    enabled: false
  },
  stroke: {
    curve: 'smooth'
  },
  xaxis: {
    type: 'datetime',
    categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
  },
  tooltip: {
    x: {
      format: 'dd/MM/yy HH:mm'
    },
  },
  };

  var spline = new ApexCharts(document.querySelector("#spline"), options);
  spline.render();




// add task model
document.addEventListener("DOMContentLoaded", function () {
    const modalTaskAdd = document.getElementById('modalTaskAdd');

    if (!modalTaskAdd) return; // Exit if modal does not exist

    function openModalTaskAddF() {
        if (!modalTaskAdd) return; // Ensure modal exists
        modalTaskAdd.classList.remove('hidden');
        setTimeout(() => {
            modalTaskAdd.classList.remove('opacity-0');
            const modalContent = modalTaskAdd.querySelector('.transform');
            if (modalContent) {
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }
        }, 10);
    }

    function closeModalTaskAddF() {
        if (!modalTaskAdd) return; // Ensure modal exists
        modalTaskAdd.classList.add('opacity-0');
        const modalContent = modalTaskAdd.querySelector('.transform');
        if (modalContent) {
            modalContent.classList.add('scale-95');
            modalContent.classList.remove('scale-100');
        }

        setTimeout(() => {
            modalTaskAdd.classList.add('hidden');
        }, 300);
    }

    // Close modal when clicking outside only if it matches the modal
    modalTaskAdd.addEventListener('click', (e) => {
        if (e.target === modalTaskAdd) {
            closeModalTaskAddF();
        }
    });

    // Attach functions to global scope safely
    window.openModalTaskAddF = openModalTaskAddF;
    window.closeModalTaskAddF = closeModalTaskAddF;
});

document.addEventListener("DOMContentLoaded", function () {


    // Select all project tabs and content sections
    const projectTabs = document.querySelectorAll(".project-tab");
    const projectContents = document.querySelectorAll(".project-content");

    // Function to switch project tabs
    function switchProjectTab(projectId) {
        // Hide all content sections
        projectContents.forEach(content => content.classList.add("hidden"));

        // Remove active class from all tabs
        projectTabs.forEach(tab => {
            tab.classList.remove("active-project-tab", "text-blue-500", "font-semibold", "bg-white","rounded");
            tab.classList.add("text-white");
        });

        // Show the selected project's content
        document.getElementById(projectId).classList.remove("hidden");

        // Activate the clicked tab
        const activeTab = document.querySelector(`[data-project="${projectId}"]`);
        activeTab.classList.add("active-project-tab", "text-blue-500", "font-semibold","bg-white", "rounded");
        activeTab.classList.remove("text-white");
    }

    // Attach event listeners to each project tab
    projectTabs.forEach(tab => {
        tab.addEventListener("click", () => {
            switchProjectTab(tab.getAttribute("data-project"));
        });
    });

    // Initialize with the first tab active
    if (projectTabs.length > 0) {
        switchProjectTab(projectTabs[0].getAttribute("data-project"));
    }



    });





    document.addEventListener("DOMContentLoaded", function () {
        const tabButtons = document.querySelectorAll(".tab-button");
        const tabContents = document.querySelectorAll(".tab-content");

        if (tabButtons.length === 0 || tabContents.length === 0) {
            return;
        }

        function switchTab(tabName) {
            // Hide all tab contents
            tabContents.forEach(content => content.classList.add("hidden"));

            // Reset all tab buttons
            tabButtons.forEach(button => {
                button.classList.remove("text-blue-500", "font-bold", "border-t-3", "border-blue-500", "bg-blue-50" );
                button.classList.add("text-slate-500");
            });

            // Show selected tab content
            const activeTab = document.getElementById(tabName);
            if (activeTab) {
                activeTab.classList.remove("hidden");
            }

            // Highlight selected tab button
            const activeButton = document.querySelector(`.tab-button[data-tab="${tabName}"]`);
            if (activeButton) {
                activeButton.classList.add("text-blue-500", "font-bold", "border-t-3", "border-blue-500","bg-blue-50" );
                activeButton.classList.remove("text-slate-500");
            }
        }

        tabButtons.forEach(button => {
            button.addEventListener("click", () => {
                switchTab(button.getAttribute("data-tab"));
            });
        });

        // Initialize first tab
        switchTab("overview");
    });





    document.addEventListener("DOMContentLoaded", function(){
        // invite employee
     const avatarGroup = document.getElementById('avatarGroup');
     const inviteModal = document.getElementById('inviteModal');
     const inviteForm = document.getElementById('inviteForm');
     const closeModal = document.getElementById('closeModal');

     if (avatarGroup && inviteModal && inviteForm && closeModal) {
         avatarGroup.addEventListener('click', () => {
             inviteModal.classList.remove('hidden');
             setTimeout(() => {
                 inviteForm.classList.remove('scale-95', 'opacity-0');
                 inviteForm.classList.add('scale-100', 'opacity-100');
             }, 50);
         });

         closeModal.addEventListener('click', () => {
             inviteForm.classList.remove('scale-100', 'opacity-100');
             inviteForm.classList.add('scale-95', 'opacity-0');
             setTimeout(() => {
                 inviteModal.classList.add('hidden');
             }, 300);
         });

         inviteModal.addEventListener('click', (e) => {
             if (e.target === inviteModal) {
                 closeModal.click();
             }
         });
     } else {
         console.error("One or more elements not found. Check your HTML structure.");
     }

     // chat new add
     const openInvitePopup = document.getElementById('openInvitePopup');
     const invitePopupWrapper = document.getElementById('invitePopupWrapper');
     const invitePopupForm = document.getElementById('invitePopupForm');
     const closeInvitePopup = document.getElementById('closeInvitePopup');

     if (!openInvitePopup || !invitePopupWrapper || !invitePopupForm || !closeInvitePopup) {
        console.warn("Some elements are missing, skipping popup script.");
    } else {
        openInvitePopup.addEventListener('click', () => {
            invitePopupWrapper.classList.remove('hidden');
            setTimeout(() => {
                invitePopupForm.classList.remove('scale-95', 'opacity-0');
                invitePopupForm.classList.add('scale-100', 'opacity-100');
            }, 50);
        });

        closeInvitePopup.addEventListener('click', () => {
            invitePopupForm.classList.remove('scale-100', 'opacity-100');
            invitePopupForm.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                invitePopupWrapper.classList.add('hidden');
            }, 300);
        });

        invitePopupWrapper.addEventListener('click', (e) => {
            if (e.target === invitePopupWrapper) {
                closeInvitePopup.click();
            }
        });
    }

    });






    // document.addEventListener("DOMContentLoaded", function () {
    //     const modalTask = document.getElementById("projectModalTask");
    //     const overlayTask = document.getElementById("modalOverlayTask");
    //     const closeModalTask = document.getElementById("closeModalTask");

    //     document.querySelectorAll(".open-modal-task-project").forEach((element) => {
    //         element.addEventListener("click", function (event) {
    //             event.preventDefault();
    //             modalTask.classList.remove("translate-x-full");
    //             overlayTask.classList.remove("hidden"); // Show overlay
    //         });
    //     });

    //     // Close modal when clicking the button
    //     closeModalTask.addEventListener("click", function () {
    //         modalTask.classList.add("translate-x-full");
    //         overlayTask.classList.add("hidden"); // Hide overlay
    //     });

    //     // Close modal when clicking on the overlay
    //     overlayTask.addEventListener("click", function () {
    //         modalTask.classList.add("translate-x-full");
    //         overlayTask.classList.add("hidden"); // Hide overlay
    //     });
    // });







    const navLinkEls = document.querySelectorAll('.nav-link');
    const windowPathname = window.location.pathname.replace(/\/$/, "").split("#")[0].split("?")[0];
    let activeFound = false;

    // Loop through each navigation link
    navLinkEls.forEach(navLinkEl => {
        try {
            let navLinkHref = new URL(navLinkEl.href, window.location.origin); // Ensure relative paths work
            let navLinkPathname = navLinkHref.pathname.replace(/\/$/, "").split("#")[0].split("?")[0];

            // Check if the current URL matches the nav link
            if (windowPathname === navLinkPathname && navLinkPathname !== "") {
                setActive(navLinkEl);
                activeFound = true;
            }
        } catch (error) {
            console.warn("Invalid URL detected:", navLinkEl.href);
        }
    });

    // Set index.html or `/` as default if no active link was found
    if (!activeFound) {
        navLinkEls.forEach(navLinkEl => {
            try {
                let navLinkHref = new URL(navLinkEl.href, window.location.origin);
                let navLinkPathname = navLinkHref.pathname.replace(/\/$/, "").split("#")[0].split("?")[0];

                if (navLinkPathname === '/index.html' || navLinkPathname === '/') {
                    setActive(navLinkEl);
                }
            } catch (error) {
                console.warn("Invalid URL detected:", navLinkEl.href);
            }
        });
    }

    // Function to apply active state
    function setActive(element) {
        element.classList.add('active');

        // Change SVG color
        const svgEl = element.querySelector('svg');
        if (svgEl) {
            svgEl.style.fill = "white";
        }

        // Change text color (find the nearest relevant text container)
        const textEl = element.querySelector('span, p, a') || element.closest('.nav-text');
        if (textEl) {
            textEl.style.color = "white";
        }
    }



    document.addEventListener("DOMContentLoaded", function () {
        const modalpro = document.getElementById('modalpro');

        if (!modalpro) return; // Exit if modal does not exist

        function openModalPrjectF() {
            if (!modalpro) return; // Ensure modal exists
            modalpro.classList.remove('hidden');
            setTimeout(() => {
                modalpro.classList.remove('opacity-0');
                const modalContent = modalpro.querySelector('.modal-content');
                if (modalContent) {
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }
            }, 10);
        }

        function closeModalProjectF() {
            if (!modalpro) return; // Ensure modal exists
            modalpro.classList.add('opacity-0');
            const modalContent = modalpro.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.add('scale-95');
                modalContent.classList.remove('scale-100');
            }

            setTimeout(() => {
                modalpro.classList.add('hidden');
            }, 300);
        }

        // Close modal when clicking outside only if it matches the modal
        modalpro.addEventListener('click', (e) => {
            if (e.target === modalpro) {
                closeModalProjectF();
            }
        });

        // Attach functions to global scope safely
        if (typeof window.openModalPrjectF === "undefined") {
            window.openModalPrjectF = openModalPrjectF;
        }

        if (typeof window.closeModalProjectF === "undefined") {
            window.closeModalProjectF = closeModalProjectF;
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        const addNewTaskToProject = document.getElementById('add-new-task-to-project');

        if (!addNewTaskToProject) return; // Exit if modal does not exist

        function openAddNewTaskToProject() {
            if (!addNewTaskToProject) return; // Ensure modal exists
            addNewTaskToProject.classList.remove('hidden');
            setTimeout(() => {
                addNewTaskToProject.classList.remove('opacity-0');
                const modalContent = addNewTaskToProject.querySelector('.modal-content');
                if (modalContent) {
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }
            }, 10);
        }

        function closeAddNewTaskToProject() {
            if (!addNewTaskToProject) return; // Ensure modal exists
            addNewTaskToProject.classList.add('opacity-0');
            const modalContent = addNewTaskToProject.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.add('scale-95');
                modalContent.classList.remove('scale-100');
            }

            setTimeout(() => {
                addNewTaskToProject.classList.add('hidden');
            }, 300);
        }

        // Close modal when clicking outside only if it matches the modal
        addNewTaskToProject.addEventListener('click', (e) => {
            if (e.target === addNewTaskToProject) {
                closeAddNewTaskToProject();
            }
        });

        // Attach functions to global scope safely
        if (typeof window.openAddNewTaskToProject === "undefined") {
            window.openAddNewTaskToProject = openAddNewTaskToProject;
        }

        if (typeof window.closeAddNewTaskToProject === "undefined") {
            window.closeAddNewTaskToProject = closeAddNewTaskToProject;
        }
    });











    $(document).ready(function () {
        $('#example').DataTable();
        $('#example1').DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#example5').DataTable();
        $('#example6').DataTable();
    });

    // Ensure function is available globally
    function triggerFileInput() {
        const fileInput = document.getElementById("fileInput");
        if (!fileInput) {
            console.error("File input not found!");
            return;
        }
        fileInput.click();
    }

    document.addEventListener("DOMContentLoaded", function () {
        console.log("javsript loaded ")



        // swiper slider
         new Swiper('.swiper', {
             loop: true,
             slidesPerView: 3,
             spaceBetween: 10,
             navigation: {
                 nextEl: '.swiper-button-next',
                 prevEl: '.swiper-button-prev',
             },
             breakpoints: {
                 1280: { slidesPerView: 3, spaceBetween: 10 },
                 1024: { slidesPerView: 2, spaceBetween: 20 },
                 640: { slidesPerView: 1, spaceBetween: 10 }
             }
         });



     // master sub menu
     const sidebarr = document.getElementById("sidebar-left");
         const sidebarOverlayy = document.getElementById("sidebarOverlay-left");
         const openSidebarButton = document.getElementById("openSidebar");
         const closeSidebarButton = document.getElementById("closeSidebar");

         // Function to open the sidebar
         function openSidebar() {
             sidebarr.classList.remove("-translate-x-full");
             sidebarr.classList.add("translate-x-0");
             sidebarOverlayy.classList.remove("hidden");
         }

         // Function to close the sidebar
         function closeSidebar() {
             sidebarr.classList.remove("translate-x-0");
             sidebarr.classList.add("-translate-x-full");
             sidebarOverlayy.classList.add("hidden");
         }

         // Event listeners
         openSidebarButton.addEventListener("click", function (event) {
             event.preventDefault();
             openSidebar();
         });

         closeSidebarButton.addEventListener("click", closeSidebar);
         sidebarOverlayy.addEventListener("click", closeSidebar);


    // master sub menu
     const sidebarSec = document.getElementById("sidebar-left-sec");
         const sidebarOverlaySec = document.getElementById("sidebarOverlay-left-sec");
         const openSidebarButtonSec = document.getElementById("openSidebar-sec");
         const closeSidebarButtonSec = document.getElementById("closeSidebar-sec");

         // Function to open the sidebar
         function openSidebarSec() {
             sidebarSec.classList.remove("-translate-x-full");
             sidebarSec.classList.add("translate-x-0");
             sidebarOverlaySec.classList.remove("hidden");
         }

         // Function to close the sidebar
         function closeSidebarSec() {
             sidebarSec.classList.remove("translate-x-0");
             sidebarSec.classList.add("-translate-x-[600px]");
             sidebarOverlaySec.classList.add("hidden");
         }

         // Event listeners
         openSidebarButtonSec.addEventListener("click", function (event) {
             event.preventDefault();
             openSidebarSec();
         });

         closeSidebarButtonSec.addEventListener("click", closeSidebarSec);
         sidebarOverlaySec.addEventListener("click", closeSidebarSec);



        //  // profile menu
        //  const profileTrigger = document.getElementById("profileTrigger");
        //  const profilePopup = document.getElementById("profilePopup");

        //  profileTrigger.addEventListener("click", function (event) {
        //      event.stopPropagation();
        //      profilePopup.classList.toggle("hidden");
        //  });

        //  document.addEventListener("click", function (event) {
        //      if (!profileTrigger.contains(event.target) && !profilePopup.contains(event.target)) {
        //          profilePopup.classList.add("hidden");
        //      }
        //  });




         // task lists
         const taskTrigger = document.getElementById("taskTrigger");
         const taskPopup = document.getElementById("taskPopup");

         taskTrigger.addEventListener("click", function (event) {
             event.stopPropagation();
             taskPopup.classList.toggle("hidden");
         });

         document.addEventListener("click", function (event) {
             if (!taskTrigger.contains(event.target) && !taskPopup.contains(event.target)) {
                 taskPopup.classList.add("hidden");
             }
         });

         // chat screen show
         const optionsBtns = document.getElementsByClassName("chatOptionsBtn-js");
         const optionsMenus = document.getElementsByClassName("chatOptionsMenu-js");

         Array.from(optionsBtns).forEach((btn, index) => {
             btn.addEventListener("click", (e) => {
                 e.stopPropagation();

                 // Check if the current menu is already open
                 const isAlreadyOpen = !optionsMenus[index].classList.contains("hidden");

                 // Close all menus first
                 Array.from(optionsMenus).forEach((menu) => {
                     menu.classList.add("hidden");
                 });

                 // Toggle only if it was not already open
                 if (!isAlreadyOpen) {
                     optionsMenus[index].classList.remove("hidden");
                 }
             });
         });

         // Hide all dropdowns when clicking outside
         document.addEventListener("click", (e) => {
             Array.from(optionsMenus).forEach((menu) => {
                 if (!menu.classList.contains("hidden")) {
                     menu.classList.add("hidden");
                 }
             });
         });

     const chatItemss = document.querySelectorAll('.chat-item-js');
     const chatSectionss = document.querySelectorAll('.chat-section-js');
     let activeChat = null;

     //  Initially show the first chat section
     if (chatSectionss.length > 0) {
         chatSectionss.forEach((section, index) => {
             if (index === 0) {
                 section.classList.remove('hidden');
                 activeChat = chatItemss[0].getAttribute('data-chat');
             } else {
                 section.classList.add('hidden');
             }
         });
     }

     chatItemss.forEach(item => {
         item.addEventListener('click', () => {
             const chatClass = item.getAttribute('data-chat');
             const selectedSection = document.querySelector(`.${chatClass}`);

             if (activeChat === chatClass) {
                 // Hide the section if clicked again
                 selectedSection.classList.add('hidden');
                 activeChat = null;
             } else {
                 // Hide all sections
                 chatSectionss.forEach(section => section.classList.add('hidden'));

                 // Show the selected section
                 selectedSection.classList.remove('hidden');
                 activeChat = chatClass;
             }
         });


        //  tabs active
         const tabs = document.querySelectorAll(".tab");

         tabs.forEach(tab => {
             tab.addEventListener("click", function (event) {
                 event.preventDefault();

                 // Remove active class from all tabs
                 tabs.forEach(t => t.classList.remove("active"));

                 // Add active class to the clicked tab
                 tab.classList.add("active");
             });
         });
     });


    //  empolyess tabs active and chnage
     const tabs = document.querySelectorAll(".tab");
                const contents = document.querySelectorAll(".tab-content");

                tabs.forEach(tab => {
                    tab.addEventListener("click", function () {
                        const target = this.getAttribute("data-tab");

                        // Remove active class from all tabs and hide all contents
                        tabs.forEach(t => t.classList.remove("active-tab"));
                        contents.forEach(c => c.classList.add("hiddenn"));

                        // Add active class to clicked tab and show corresponding content
                        this.classList.add("active-tab");
                        document.getElementById(target).classList.remove("hiddenn");
                    });
                });
                const tabss = document.querySelectorAll(".tab");

                tabss.forEach(tab => {
                    tab.addEventListener("click", function () {
                        // Remove active class from all tabss
                        tabss.forEach(t => t.classList.remove("active"));

                        // Add active class to the clicked tab
                        this.classList.add("active");
                    });
                });



    // Get references to the button and the content to toggle
    const toggleButton = document.getElementById('toggleButton');
    const toggleContent = document.getElementById('toggleContent');

    // Add a click event listener to the button
    toggleButton.addEventListener('click', function () {
        // Toggle the 'hidden' class on the content
        toggleContent.classList.toggle('hidden');
    });


    document.getElementById("openModal").addEventListener("click", function (event) {
        event.preventDefault();
        document.getElementById("modal").classList.remove("hidden");
    });

    document.getElementById("closeModal").addEventListener("click", function () {
        document.getElementById("modal").classList.add("hidden");
    });



    window.addEventListener("click", function (event) {
        let modal = document.getElementById("modal");
        if (event.target === modal) {
            modal.classList.add("hidden");
        }
    });


    console.log("Script loaded!"); // Debugging

        const fileInput = document.getElementById("fileInput");
        const textArea = document.getElementById("message");

        if (!fileInput) {
            console.error("File input not found in DOM!");
            return;
        }

        if (!textArea) {
            console.error("Message textarea not found!");
            return;
        }

        fileInput.addEventListener("change", function () {
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const fileName = file.name;

                // Insert file name inside textarea
                const start = textArea.selectionStart;
                const end = textArea.selectionEnd;
                const text = textArea.value;

                textArea.value = text.substring(0, start) + `[Attachment: ${fileName}] ` + text.substring(end);
                textArea.focus();
                textArea.selectionStart = textArea.selectionEnd = start + fileName.length + 14;

                console.log("File selected:", fileName); // Debugging
            }
        });
    });





