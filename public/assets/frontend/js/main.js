function handleMenuEvents(navElement, menuElement) {
  if (window.innerWidth > 1024) {
    navElement.addEventListener("mouseover", function () {
      showMenu(menuElement);
      showMenu(overlay);
    });
    navElement.addEventListener("mouseleave", function () {
      hideMenu(menuElement);
      hideMenu(overlay);
    });

    menuElement.addEventListener("mouseover", function () {

      showMenu(menuElement);
      showMenu(overlay);
      navElement.classList.add(
        "bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)]",
        "bg-clip-text",
        "text-transparent",
        "after:w-full"
      );
        $(navElement).parent().find('img').hide();
        $(navElement).parent().find('img.active').show().css('transform','rotate(180deg)');
    });

    menuElement.addEventListener("mouseleave", function () {
      hideMenu(menuElement);
      hideMenu(overlay);
      navElement.classList.remove(
        "bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)]",
        "bg-clip-text",
        "text-transparent",
        "after:w-full"
      );
      $(navElement).parent().find('img').show();
      $(navElement).parent().find('img.active').hide().css('transform','rotate(0)');
    });
  } else {
    navElement.addEventListener("click", function () {
      showMenu(menuElement);
      hideMenu(navMenu);
      hideMenu(menuText);
      showMenu(gobackText);
    });
    gobackText.addEventListener("click", function () {
      hideMenu(gobackText);
      showMenu(menuText);
      showMenu(navMenu);
      hideMenu(menuElement);
    });
  }
}
function showMenu(menuElement) {
  menuElement.classList.add("block");
  menuElement.classList.remove("hidden");
}

function hideMenu(menuElement) {
  menuElement.classList.add("hidden");
  menuElement.classList.remove("block");
}
const navChild1 = document.querySelector("#nav-child-1");
const childMenu1 = document.querySelector("#child-menu-1");
const overlay = document.querySelector("#overlay-menu");
const navMenu = document.querySelector("#nav-menu");
const navChild2 = document.querySelector("#nav-child-2");
const childMenu2 = document.querySelector("#child-menu-2");
const menuText = document.querySelector(".menu-text");
const gobackText = document.querySelector(".goback-text");

handleMenuEvents(navChild1, childMenu1);
if(navChild2 && childMenu2) {
    handleMenuEvents(navChild2, childMenu2);
}

// Tabs
function openTab(tabId) {
  // Hide all tabs
  const tabContents = document.querySelectorAll(".tab-content");
  tabContents.forEach((tabContent) => {
    tabContent.classList.add("hidden");
  });

  // Deactivate all tabs
  const tabs = document.querySelectorAll(".tab-btn");
  tabs.forEach((tab) => {
    tab.classList.remove("bg-[rgba(10,_90,_200,_0.08)]",`activeTab`);
  });
  const tabsText = document.querySelectorAll(".tab-text");
  tabsText.forEach((tab) => {
    tab.classList.remove("bg-clip-text", "text-transparent", "bg-blue-linear");
  });
  // Show the selected tab
  const selectedTab = document.getElementById(tabId);
  if (selectedTab) {
    selectedTab.classList.remove("hidden");

    // Activate the clicked tab
    const clickedTab = document.querySelector(
      `[onclick="openTab('${tabId}')"]`,
    );
    const clickedTabText = document.querySelector(
      `[onclick="openTab('${tabId}')"] span`,
    );
    const clickedTabTextSVG = document.querySelector(
      `[onclick="openTab('${tabId}')"] svg`,
    );
    console.log(clickedTabText);
    if (clickedTab) {
      clickedTab.classList.add("bg-[rgba(10,_90,_200,_0.08)]", `activeTab`);
      clickedTabText.classList.add(
        "bg-clip-text",
        "text-transparent",
        "bg-blue-linear",
      );
      
    }
  }
}
// Scroll animate
document.addEventListener("DOMContentLoaded", function () {
  const blocks = document.querySelectorAll(
    ".scroll-animate, .scroll-animate2, .scroll-animateLeft,.scroll-animateLeft2,.scroll-animateRight",
  );

  function animateBlock(block, animationClass) {
    const blockPosition = block.getBoundingClientRect().top;
    const screenPosition = window.innerHeight / 1.3;

    if (blockPosition < screenPosition) {
      block.classList.add(animationClass);
      block.classList.remove("opacity-0");
    }
  }

  function checkScroll() {
    blocks.forEach((block) => {
      if (block.classList.contains("scroll-animate")) {
        animateBlock(block, "animate-[dropInBottom_1s_200ms_ease_backwards]");
      } else if (block.classList.contains("scroll-animate2")) {
        animateBlock(block, "animate-[dropInBottom_1s_400ms_ease_backwards]");
      } else if (block.classList.contains("scroll-animateLeft")) {
        animateBlock(block, "animate-[dropInLeft_1s_200ms_ease_backwards]");
      } else if (block.classList.contains("scroll-animateLeft2")) {
        animateBlock(block, "animate-[dropInLeft_1s_400ms_ease_backwards]");
      } else if (block.classList.contains("scroll-animateRight")) {
        animateBlock(block, "animate-[dropInRight_1s_200ms_ease_backwards]");
      }
    });
  }

  window.addEventListener("scroll", checkScroll);
  checkScroll();
});

const collapseFaq = document.querySelectorAll(".collapse-faq");
collapseFaq.forEach((faq) => {
    faq.addEventListener("click", () => {
        const contentFaq = faq.querySelector(".content-body");
        const contentFaqEl = faq.querySelector(".content-body div");
        const svgFaq = faq.querySelector("div:last-child img");
        if (contentFaq.offsetHeight === 1) {
            contentFaq.style.maxHeight = `${contentFaqEl.offsetHeight}px`;
        } else {
            contentFaq.style.maxHeight = `0px`;
        }
        svgFaq.classList.toggle("rotate-180");
    });
});
