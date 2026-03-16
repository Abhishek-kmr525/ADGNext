on run argv
	if (count of argv) is not 2 then error "Usage: osascript build_adgnext_demo.applescript <deck-output> <movie-output>"
	set deckPath to item 1 of argv
	set moviePath to item 2 of argv
	set scriptPath to POSIX path of (path to me)
	set repoRoot to do shell script "cd " & quoted form of ((do shell script "dirname " & quoted form of scriptPath) & "/..") & " && pwd"
	set heroImage to POSIX file (repoRoot & "/assets/img/hero-img-2.png")
	set dashboardImage to POSIX file (repoRoot & "/assets/img/dashboard-2.png")
	set tabletImage to POSIX file (repoRoot & "/assets/img/tablet-mockup.png")
	set presenterImage to POSIX file (repoRoot & "/assets/img/human-2.png")
	set faviconImage to POSIX file (repoRoot & "/assets/img/favicon.png")
	set customersImage to POSIX file (repoRoot & "/assets/img/customers-group.png")

	tell application "Keynote"
		activate
		if playing is true then tell front document to stop
		set docRef to make new document with properties {document theme:theme "White", width:1920, height:1080}
		tell docRef
			set base slide of first slide to master slide "Blank"

			tell first slide
				set titleBox to make new text item with properties {object text:"ADGNext ERP"}
				set position of titleBox to {96, 110}
				set width of titleBox to 860
				set height of titleBox to 90

				set subtitleBox to make new text item with properties {object text:"Run your business from one intelligent platform."}
				set position of subtitleBox to {96, 210}
				set width of subtitleBox to 900
				set height of subtitleBox to 100

				set bodyBox to make new text item with properties {object text:"A modern ERP experience for enterprises, manufacturers, and multi-function teams."}
				set position of bodyBox to {96, 320}
				set width of bodyBox to 900
				set height of bodyBox to 130

				set modulesBox to make new text item with properties {object text:"Finance  •  Supply Chain  •  Manufacturing  •  CRM"}
				set position of modulesBox to {96, 470}
				set width of modulesBox to 900
				set height of modulesBox to 80

				set heroRef to make new image with properties {file:heroImage}
				set height of heroRef to 500
				set position of heroRef to {960, 90}

				set presenterRef to make new image with properties {file:presenterImage}
				set height of presenterRef to 320
				set position of presenterRef to {1280, 560}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			set slide2 to make new slide with properties {base slide:master slide "Blank"}
			tell slide2
				set titleBox to make new text item with properties {object text:"One ERP. Every Function. Zero Silos."}
				set position of titleBox to {96, 100}
				set width of titleBox to 860
				set height of titleBox to 100

				set bodyBox to make new text item with properties {object text:"ADGNext connects finance, HR, supply chain, manufacturing, and sales in one system so teams can work from one source of truth."}
				set position of bodyBox to {96, 220}
				set width of bodyBox to 900
				set height of bodyBox to 200

				set imageRef to make new image with properties {file:dashboardImage}
				set height of imageRef to 420
				set position of imageRef to {980, 120}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			set slide3 to make new slide with properties {base slide:master slide "Blank"}
			tell slide3
				set titleBox to make new text item with properties {object text:"From Order To Delivery"}
				set position of titleBox to {96, 100}
				set width of titleBox to 860
				set height of titleBox to 100

				set bodyBox to make new text item with properties {object text:"Track the workflow across sales, inventory, production, finance, and reporting. No more disconnected tools, duplicate entries, or delayed decisions."}
				set position of bodyBox to {96, 220}
				set width of bodyBox to 900
				set height of bodyBox to 220

				set imageRef1 to make new image with properties {file:tabletImage}
				set height of imageRef1 to 300
				set position of imageRef1 to {980, 110}

				set imageRef2 to make new image with properties {file:dashboardImage}
				set height of imageRef2 to 250
				set position of imageRef2 to {1160, 470}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			set slide4 to make new slide with properties {base slide:master slide "Blank"}
			tell slide4
				set titleBox to make new text item with properties {object text:"Built For Multiple Industries"}
				set position of titleBox to {96, 100}
				set width of titleBox to 860
				set height of titleBox to 100

				set bodyBox to make new text item with properties {object text:"Manufacturing, retail, logistics, construction, and growing enterprises can start faster with workflow-ready processes and better operational visibility."}
				set position of bodyBox to {96, 220}
				set width of bodyBox to 900
				set height of bodyBox to 220

				set imageRef1 to make new image with properties {file:heroImage}
				set height of imageRef1 to 320
				set position of imageRef1 to {980, 110}

				set imageRef2 to make new image with properties {file:customersImage}
				set height of imageRef2 to 90
				set position of imageRef2 to {1320, 520}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			set slide5 to make new slide with properties {base slide:master slide "Blank"}
			tell slide5
				set titleBox to make new text item with properties {object text:"Smarter Visibility. Better Control."}
				set position of titleBox to {96, 100}
				set width of titleBox to 860
				set height of titleBox to 100

				set bodyBox to make new text item with properties {object text:"Leaders get clearer reporting, teams move faster, and operations stay aligned with live data across every department."}
				set position of bodyBox to {96, 220}
				set width of bodyBox to 900
				set height of bodyBox to 200

				set imageRef1 to make new image with properties {file:dashboardImage}
				set height of imageRef1 to 360
				set position of imageRef1 to {980, 120}

				set imageRef2 to make new image with properties {file:presenterImage}
				set height of imageRef2 to 240
				set position of imageRef2 to {1320, 560}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			set slide6 to make new slide with properties {base slide:master slide "Blank"}
			tell slide6
				set titleBox to make new text item with properties {object text:"See ADGNext In Action"}
				set position of titleBox to {96, 100}
				set width of titleBox to 860
				set height of titleBox to 100

				set bodyBox to make new text item with properties {object text:"Request a demo and discover how ADGNext helps your business scale with confidence."}
				set position of bodyBox to {96, 220}
				set width of bodyBox to 900
				set height of bodyBox to 180

				set imageRef1 to make new image with properties {file:faviconImage}
				set height of imageRef1 to 180
				set position of imageRef1 to {1060, 170}

				set imageRef2 to make new image with properties {file:presenterImage}
				set height of imageRef2 to 320
				set position of imageRef2 to {1280, 460}

				set transition properties to {transition effect:dissolve, transition duration:0.6, automatic transition:true, transition delay:6}
			end tell

			save in POSIX file deckPath
		end tell

		with timeout of 1800 seconds
			export docRef to POSIX file moviePath as QuickTime movie with properties {movie format:large}
		end timeout
		close docRef saving yes
	end tell
end run
