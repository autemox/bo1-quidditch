

radConstant=57.2957795;


function redeclareInventoryArrays()
{
	inventory=new Array();
	inventory["name"]=new Array();
	inventory["visual"]=new Array();
	inventory["slot"]=new Array();
	inventory["stats"]=new Array();
	inventory["description"]=new Array();
	inventory["colors"]=new Array();
	inventory["id"]=new Array();
	inventory["cost"]=new Array();
	
	equipped=new Array();
	equipped["name"]=new Array();
	equipped["visual"]=new Array();
	equipped["slot"]=new Array();
	equipped["stats"]=new Array();
	equipped["description"]=new Array();
	equipped["colors"]=new Array();
	equipped["id"]=new Array();
	equipped["cost"]=new Array();
	
	shop=new Array();
	shop["name"]=new Array();
	shop["visual"]=new Array();
	shop["slot"]=new Array();
	shop["stats"]=new Array();
	shop["description"]=new Array();
	shop["colors"]=new Array();
	shop["id"]=new Array();
	shop["cost"]=new Array();
}






// for charcater customization and selection
CC=new Array();

CC["Hair"]=new Array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15);
CC["Freckles"]=new Array(0,1,2,3);
CC["Scars"]=new Array(0,1,2,3);
CC["Eyebrows"]=new Array(0,1);
CC["Eyes"]=new Array(1,2,3,4,5,6,7);
CC["Facial Hair"]=new Array(0,1,2,3,4,5,6);
CC["Face"]=new Array(1,2);
CC["Ears"]=new Array(1,2);

//							white    black  darkbrown  brown   orange   yellow	green 	lightblue	purp	pink	bri.orange  red
CC["HairColor"]=new Array("D5D5D5","000000","74511D","B47232","FF8E44","FFFF77","00AA33","77F2FF","7000BB","F177FF","FFC744","FF5E5E");
CC["SkinColor"]=new Array(1,2,3,4);
//						lightbrown darkbrown grey    black   green    royblue  skyblue
CC["EyeColor"]=new Array("C68F5B","8B5E30","555555","000000","24B300","0099FF","6FF1FF");

//							red     orange   yellow  lime       green  sky blue   royblue blue  purple       pink     white    grey    black    brown
CC["TeamColor1"]=new Array("FF2B2B","FFBF2B","FFFF2B","AAFF2B","00DD2C","2BFFFF","2BBFFF","2B40FF","BF2BFF","FF91EA","FFFFFF","7B7B7B","000000","916422");
CC["TeamColor2"]=new Array("FF2B2B","FFBF2B","FFFF2B","AAFF2B","00DD2C","2BFFFF","2BBFFF","2B40FF","BF2BFF","FF91EA","FFFFFF","7B7B7B","000000","916422");
CC["teamName"]=new Array("Hufflepuff","Ravenclaw","Slytherin","Gryffindor");

pTeams=new Array();
pTeams["name"]=new Array("Hufflepuff","Ravenclaw","Slytherin","Gryffindor");
pTeams["color1"]=new Array("FFFF1A","5E1AFF","29FF11","FF1A1A");
pTeams["color2"]=new Array("000000","8C8B1E","E4E3B4","FFEE5E");


// appearance:               hair type hair color team name   color 1,   color 2,   eye color, eyes, skincolor, freckles, facial hair, ears, face, scars, nose, eyebrows, item:robes, item:shirt, item:pants, item:shoes, item:hats, item:earrings, item:behind-ear object, item: in-hand object, item:off-hand object, item:Eye Wear, item:Scarf, item:Necklace, item:Nose Ring, item:Belly Ring, item:mount, item:pet, item: cape, item:shoulders, item:gloves 
appearanceTemplate=new Array("Hair","HairColor","teamName","TeamColor1","TeamColor2","EyeColor","Eyes","SkinColor","Freckles","Facial Hair","Ears","Face","Scars","Nose","Eyebrows","Robes","Shirt","Pants","Shoes","Hat","Earrings","Behind-Ear Object","In-Hand Object","Off-Hand Object","Eye Wear","Scarf","Necklace","Nose Ring","Belly Ring","Mount","Pet","Cape","Shoulders","Gloves");




//temp  

// CONVERTS LETTERS INTO THEIR RESPECTIVE GETCODES
function keyCoded(letter)
{
	if(letter=="a") return 65; if(letter=="b") return 66; if(letter=="c") return 67; if(letter=="d") return 68; if(letter=="e") return 69;
	if(letter=="f") return 70; if(letter=="g") return 71; if(letter=="h") return 72; if(letter=="i") return 73; if(letter=="j") return 74;
	if(letter=="k") return 75; if(letter=="l") return 76; if(letter=="m") return 77; if(letter=="n") return 78; if(letter=="o") return 79;
	if(letter=="p") return 80; if(letter=="q") return 81; if(letter=="r") return 82; if(letter=="s") return 83; if(letter=="t") return 84;
	if(letter=="u") return 85; if(letter=="v") return 86; if(letter=="w") return 87; if(letter=="x") return 88; if(letter=="y") return 89;
	if(letter=="z") return 90;
		 
	if(letter=="left") return 37; if(letter=="up") return 38; if(letter=="right") return 39; if(letter=="down") return 40;
		 
	if(letter=="1") return 49; if(letter=="2") return 50; if(letter=="3") return 51; if(letter=="4") return 52; if(letter=="5") return 53;
	if(letter=="6") return 54; if(letter=="7") return 55; if(letter=="8") return 56; if(letter=="9") return 57; if(letter=="0") return 58;
}

function playerAppearanceInitiate(obj,appearance)
{
	//trace("applying appearance to: "+obj+" appearance: "+appearance);
	var splited=appearance.split(",");
	
	_root[obj].appearance=appearance;
	
	var iMax=appearanceTemplate.length;
	for(var i=0;i<iMax;i++)
	{
		_root[appearanceTemplate[i]]=splited[i];
		
		//trace("appearanceTemplate["+i+"], setting "+appearanceTemplate[i]+" to "+_root[appearanceTemplate[i]]);
		
		testForColorInfo=splited[i].split("[c]");
		if(testForColorInfo[1]!=undefined)
		{
			_root[appearanceTemplate[i]]=testForColorInfo[0];
			_root[appearanceTemplate[i]+"C1"]=testForColorInfo[1];
			_root[appearanceTemplate[i]+"C2"]=testForColorInfo[2];
			_root[appearanceTemplate[i]+"C3"]=testForColorInfo[3];
			testForColorInfo=undefined;
		}
	}
	
	//"Face",
	_root[obj].chara.head.face.shape.gotoAndStop("f"+Face);
	//"Hair",
	_root[obj].chara.head.hair.gotoAndStop("f"+Hair);
	_root[obj].chara.hairB.gotoAndStop("f"+Hair);
	//"HairColor",
	applyColor(obj+".chara.head.hair.colorable",HairColor);
	applyColor(obj+".chara.hairB.colorable",HairColor);
	applyColor(obj+".chara.head.facialHair.hc",HairColor);
	//"teamName",
	//"TeamColor1",
	applyColor("bg1.colorable",TeamColor1);
	applyColor("bg0.colorable",TeamColor1);
	//"TeamColor2",
	applyColor("bg2.colorable",TeamColor2);
	applyColor("bg3.colorable",TeamColor2);
	applyColor("bg4.colorable",TeamColor2);
	//"EyeColor",
	_root[obj].chara.head.eyes.gotoAndStop("f"+Eyes);
	//"Eyes",
	applyColor(obj+".chara.head.eyes.colorable",EyeColor);
	var temp=ran("number",1,160);
	_root[obj].chara.head.eye1.gotoAndPlay(temp);
	_root[obj].chara.head.eye2.gotoAndPlay(temp);
	//"SkinColor",
	// see below, i had to put it at the bottom
	//"Freckles",
	_root[obj].chara.head.freckles.gotoAndStop("f"+Freckles);
	//"Facial Hair",
	_root[obj].chara.head.facialHair.gotoAndStop("f"+_root["Facial Hair"]);
	applyColor(obj+".chara.head.facialHair.c1",_root["Facial HairC1"]);
	//"Ears",
	_root[obj].chara.head.face.ears.gotoAndStop("f"+Ears);
	//"Scars",
	_root[obj].chara.head.scars.gotoAndStop("f"+Scars);
	//"Nose",
	//trace("nose:"+Nose);
	_root[obj].chara.head.face.nose.gotoAndStop("f"+Nose);
	//"Nose",
	_root[obj].chara.head.face.eyebrows.gotoAndStop("f"+Eyebrows);
	//"Robes",
	_root[obj].chara.body.robes.gotoAndStop("f"+Robes);
	applyColor(obj+".chara.body.robes.c1",RobesC1);
	applyColor(obj+".chara.body.robes.c2",RobesC2);
	//"Shirt",
	_root[obj].chara.body.shirt.gotoAndStop("f"+Shirt);
	applyColor(obj+".chara.body.shirt.c1",ShirtC1);
	applyColor(obj+".chara.body.shirt.c2",ShirtC2);
	//"Pants",
	_root[obj].chara.body.pants.gotoAndStop("f"+Pants);
	applyColor(obj+".chara.body.pants.c1",PantsC1);
	applyColor(obj+".chara.body.pants.c2",PantsC2);
	//"Shoes",
	//trace("for shoes we have "+Shoes+" with color "+ShoesC1);
	_root[obj].chara.foot1.gotoAndStop("f"+Shoes);
	_root[obj].chara.foot2.gotoAndStop("f"+Shoes);
	applyColor(obj+".chara.foot1.colorable",ShoesC1);
	applyColor(obj+".chara.foot1.colorable",ShoesC2);
	applyColor(obj+".chara.foot2.colorable",ShoesC1);
	applyColor(obj+".chara.foot2.colorable",ShoesC2);
	//"Hat",
	_root[obj].chara.head.hat.gotoAndStop("f"+Hat);
	applyColor(obj+".chara.head.hat.c1",HatC1);
	applyColor(obj+".chara.head.hat.c2",HatC2);
	//"Earrings",
	_root[obj].chara.head.earrings.gotoAndStop("f"+Earrings);
	applyColor(obj+".chara.head.earrings.c1",EarringsC1);
	applyColor(obj+".chara.head.earrings.c2",EarringsC2);
	//"Behind-Ear Object",
	//trace("behind ear objects: "+_root["Behind-Ear Object"]);
	_root[obj].chara.head.behindEar.gotoAndStop("f"+_root["Behind-Ear Object"]);
	applyColor(obj+".chara.head.behindEar.c1",_root["Behind-Ear ObjectC1"]);
	//"In-Hand Object",

	if(_global.showWand==true&&_root["In-Hand Object"]=="0") 
	{
		_root["In-Hand Object"]=1;
		_root["In-Hand ObjectC1"]="000000";
		//trace("auto added wand");
	}
	
	_root[obj].chara.hand2.item.gotoAndStop("f"+_root["In-Hand Object"]);
	applyColor(obj+".chara.hand2.item.c1",_root["In-Hand ObjectC1"]);
	//"Off-Hand Object",
	_root[obj].chara.hand1.item.gotoAndStop("f"+_root["Off-Hand Object"]);
	applyColor(obj+".chara.hand1.item.c1",_root["Off-Hand ObjectC1"]);
	//"Eye Wear",
	_root[obj].chara.head.glasses.gotoAndStop("f"+_root["Eye Wear"]);
	applyColor(obj+".chara.head.glasses.c1",_root["Eye WearC1"]);
	applyColor(obj+".chara.head.glasses.c2",_root["Eye WearC2"]);
	trace("applying alpha for eye wear... "+_root["Eye WearC3"]);
	_root[obj].chara.head.glasses.c2._alpha=Number(_root["Eye WearC3"]);
	//"Scarf",
	_root[obj].chara.scarf.gotoAndStop("f"+Scarf);
	_root[obj].chara.body.scarf.gotoAndStop("f"+Scarf);
	applyColor(obj+".chara.scarf.c1",ScarfC1);
	applyColor(obj+".chara.scarf.c2",ScarfC2);
	applyColor(obj+".chara.body.scarf.c1",ScarfC1);
	//"Necklace",
	_root[obj].chara.body.necklace.gotoAndStop("f"+Necklace);
	applyColor(obj+".chara.body.necklace.c1",NecklaceC1);
	applyColor(obj+".chara.body.necklace.c2",NecklaceC2);
	//"Nose Ring",
	_root[obj].chara.head.nosering.gotoAndStop("f"+_root["Nose Ring"]);
	applyColor(obj+".chara.head.nosering.c1",_root["Nose Ring"]);
	//"Belly Ring",
	_root[obj].chara.body.bellyring.gotoAndStop("f"+_root["Belly Ring"]);
	applyColor(obj+".chara.body.bellyring.c1",_root["Belly Ring"]);
	//"Mount",
	if(_global.showMount==true&&_root["Mount"]=="0")
	{
		_root["Mount"]=0;
		_root["MountC1"]="884400";
		_root["MountC2"]="D5BF00";
		_root["MountC3"]="0";
		
		//trace("auto added wand");
	}
	else trace("MOUNT NOT DEFAULT.  MOUNT: "+_root["Mount"]);
	_root[obj].chara.broom.gotoAndStop("f"+Mount);
	applyColor(obj+".chara.broom.c1",_root["MountC1"]);
	applyColor(obj+".chara.broom.c2",_root["MountC2"]);
	_root[obj].chara.broom.c3._alpha=Number(_root["MountC3"]);
	   
	  
	// figure out what to do here later...
	//"Pet",
	// figure this out later too
	//"Cape",
	_root[obj].chara.body.cape.gotoAndStop("f"+Cape);
	applyColor(obj+".chara.body.cape.c1",CapeC1);
	applyColor(obj+".chara.body.cape.c2",CapeC2);
	//"Shoulders",
	_root[obj].chara.body.shoulders.gotoAndStop("f"+Shoulders);
	applyColor(obj+".chara.body.shoulders.c1",ShouldersC1);
	applyColor(obj+".chara.body.shoulders.c2",ShouldersC2);
	//"Gloves");
	//trace("going to gloves: "+Gloves+" "+_root[obj].chara.hand2.gloves._x);
	_root[obj].chara.hand1.gloves.gotoAndStop("f"+Gloves);
	_root[obj].chara.hand2.gloves.gotoAndStop("f"+Gloves);
	applyColor(obj+".chara.hand1.gloves.c1",GlovesC1);
	applyColor(obj+".chara.hand2.gloves.c1",GlovesC1);
	
	
	
	// SKIN COLORS
	_root[obj].chara.head.face.head.gotoAndStop("f"+SkinColor);
	_root[obj].chara.head.face.ears.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.head.face.eyebrows.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.hand1.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.hand2.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.foot1.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.foot2.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.head.nose.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.body.cs.gotoAndStop("f"+SkinColor);
	_root[obj].chara.head.face.shape.cs.gotoAndStop("f"+SkinColor);

	
	_root[obj].chara.head.mouth.gotoAndStop("normal");
	
	_root[obj].chara.body.pants.gotoAndStop("f"+Pants);
	
	_root[obj].chara.foot1.gotoAndStop("f"+Shoes);
	_root[obj].chara.foot2.gotoAndStop("f"+Shoes);
	
	
	// hagrid
	if(Shirt==6) _root[obj].chara.head._y-=3;
	
	if(alias==obj)
	{
		_root.lockers2.broom.gotoAndStop("f"+Broom);
		_root.lockers2.broom._alpha=100;
	}
	
	if(_root[obj].inMatch!=true) 
	{
		_root[obj].chara.broom._alpha=0;
		
		if(_root[obj].pos=="standing")
		{
			//_root[obj].chara.hand2._x=3.85;
			//_root[obj].chara.hand2._y=6.9;
		}
	}
	else 
	{
		_root.lockers2.broom._alpha=0;
		_root[obj].chara.broom.gotoAndStop("f"+Mount);
	}
	
	if(_root.quaffle.holder==obj) _root[obj].chara.hand1.quaffle._alpha=100;
}

function playerAppearanceInitiateMasked(obj,appearance)
{
	//trace("applying appearance to: "+obj+" appearance: "+appearance);
	var splited=appearance.split(",");
	
	_root.vis.masked[obj].appearance=appearance;
	
	var iMax=appearanceTemplate.length;
	for(var i=0;i<iMax;i++)
	{
		_root[appearanceTemplate[i]]=splited[i];
		
		//trace("appearanceTemplate["+i+"], setting "+appearanceTemplate[i]+" to "+_root[appearanceTemplate[i]]);
		
		testForColorInfo=splited[i].split("[c]");
		if(testForColorInfo[1]!=undefined)
		{
			_root[appearanceTemplate[i]]=testForColorInfo[0];
			_root[appearanceTemplate[i]+"C1"]=testForColorInfo[1];
			_root[appearanceTemplate[i]+"C2"]=testForColorInfo[2];
			_root[appearanceTemplate[i]+"C3"]=testForColorInfo[3];
			testForColorInfo=undefined;
		}
	}
	
	//"Face",
	_root.vis.masked[obj].chara.head.face.shape.gotoAndStop("f"+Face);
	//"Hair",
	_root.vis.masked[obj].chara.head.hair.gotoAndStop("f"+Hair);
	_root.vis.masked[obj].chara.hairB.gotoAndStop("f"+Hair);
	//"HairColor",
	applyColor("vis.masked."+obj+".chara.head.hair.colorable",HairColor);
	applyColor("vis.masked."+obj+".chara.hairB.colorable",HairColor);
	applyColor("vis.masked."+obj+".chara.head.facialHair.hc",HairColor);
	//"teamName",
	//"TeamColor1",
	applyColor("bg1.colorable",TeamColor1);
	applyColor("bg0.colorable",TeamColor1);
	//"TeamColor2",
	applyColor("bg2.colorable",TeamColor2);
	applyColor("bg3.colorable",TeamColor2);
	applyColor("bg4.colorable",TeamColor2);
	//"EyeColor",
	_root.vis.masked[obj].chara.head.eyes.gotoAndStop("f"+Eyes);
	//"Eyes",
	applyColor("vis.masked."+obj+".chara.head.eyes.colorable",EyeColor);
	var temp=ran("number",1,160);
	_root.vis.masked[obj].chara.head.eye1.gotoAndPlay(temp);
	_root.vis.masked[obj].chara.head.eye2.gotoAndPlay(temp);
	//"SkinColor",
	// see below, i had to put it at the bottom
	//"Freckles",
	_root.vis.masked[obj].chara.head.freckles.gotoAndStop("f"+Freckles);
	//"Facial Hair",
	_root.vis.masked[obj].chara.head.facialHair.gotoAndStop("f"+_root["Facial Hair"]);
	applyColor("vis.masked."+obj+".chara.head.facialHair.c1",_root["Facial HairC1"]);
	//"Ears",
	_root.vis.masked[obj].chara.head.face.ears.gotoAndStop("f"+Ears);
	//"Scars",
	_root.vis.masked[obj].chara.head.scars.gotoAndStop("f"+Scars);
	//"Nose",
	//trace("nose:"+Nose);
	_root.vis.masked[obj].chara.head.face.nose.gotoAndStop("f"+Nose);
	//"Nose",
	_root.vis.masked[obj].chara.head.face.eyebrows.gotoAndStop("f"+Eyebrows);
	//"Robes",
	//trace("robes test: "+_root.vis.masked[obj].chara.body.robes.target+" "+Robes);
	_root.vis.masked[obj].chara.body.robes.gotoAndStop("f"+Robes);
	applyColor("vis.masked."+obj+".chara.body.robes.c1",RobesC1);
	applyColor("vis.masked."+obj+".chara.body.robes.c2",RobesC2);
	//"Shirt",
	_root.vis.masked[obj].chara.body.shirt.gotoAndStop("f"+Shirt);
	applyColor("vis.masked."+obj+".chara.body.shirt.c1",ShirtC1);
	applyColor("vis.masked."+obj+".chara.body.shirt.c2",ShirtC2);
	//"Pants",
	_root.vis.masked[obj].chara.body.pants.gotoAndStop("f"+Pants);
	applyColor("vis.masked."+obj+".chara.body.pants.c1",PantsC1);
	applyColor("vis.masked."+obj+".chara.body.pants.c2",PantsC2);
	//"Shoes",
	//trace("for shoes we have "+Shoes+" with color "+ShoesC1);
	_root.vis.masked[obj].chara.foot1.gotoAndStop("f"+Shoes);
	_root.vis.masked[obj].chara.foot2.gotoAndStop("f"+Shoes);
	applyColor("vis.masked."+obj+".chara.foot1.colorable",ShoesC1);
	applyColor("vis.masked."+obj+".chara.foot1.colorable",ShoesC2);
	applyColor("vis.masked."+obj+".chara.foot2.colorable",ShoesC1);
	applyColor("vis.masked."+obj+".chara.foot2.colorable",ShoesC2);
	//"Hat",
	_root.vis.masked[obj].chara.head.hat.gotoAndStop("f"+Hat);
	applyColor("vis.masked."+obj+".chara.head.hat.c1",HatC1);
	applyColor("vis.masked."+obj+".chara.head.hat.c2",HatC2);
	//"Earrings",
	_root.vis.masked[obj].chara.head.earrings.gotoAndStop("f"+Earrings);
	applyColor("vis.masked."+obj+".chara.head.earrings.c1",EarringsC1);
	applyColor("vis.masked."+obj+".chara.head.earrings.c2",EarringsC2);
	//"Behind-Ear Object",
	//trace("behind ear objects: "+_root["Behind-Ear Object"]);
	_root.vis.masked[obj].chara.head.behindEar.gotoAndStop("f"+_root["Behind-Ear Object"]);
	applyColor("vis.masked."+obj+".chara.head.behindEar.c1",_root["Behind-Ear ObjectC1"]);
	//"In-Hand Object",
	_root.vis.masked[obj].chara.hand2.item.gotoAndStop("f"+_root["In-Hand Object"]);
	applyColor("vis.masked."+obj+".chara.hand2.item.c1",_root["In-Hand ObjectC1"]);
	//"Off-Hand Object",
	_root.vis.masked[obj].chara.hand1.item.gotoAndStop("f"+_root["Off-Hand Object"]);
	applyColor("vis.masked."+obj+".chara.hand1.item.c1",_root["Off-Hand ObjectC1"]);
	//"Eye Wear",
	_root.vis.masked[obj].chara.head.glasses.gotoAndStop("f"+_root["Eye Wear"]);
	applyColor("vis.masked."+obj+".chara.head.glasses.c1",_root["Eye WearC1"]);
	applyColor("vis.masked."+obj+".chara.head.glasses.c2",_root["Eye WearC2"]);
	trace("applying alpha for eye wear... "+_root["Eye WearC3"]);
	_root.vis.masked[obj].chara.head.glasses.c2._alpha=Number(_root["Eye WearC3"]);
	//"Scarf",
	_root.vis.masked[obj].chara.scarf.gotoAndStop("f"+Scarf);
	_root.vis.masked[obj].chara.body.scarf.gotoAndStop("f"+Scarf);
	applyColor("vis.masked."+obj+".chara.scarf.c1",ScarfC1);
	applyColor("vis.masked."+obj+".chara.scarf.c2",ScarfC2);
	applyColor("vis.masked."+obj+".chara.body.scarf.c1",ScarfC1);
	//"Necklace",
	_root.vis.masked[obj].chara.body.necklace.gotoAndStop("f"+Necklace);
	applyColor("vis.masked."+obj+".chara.body.necklace.c1",NecklaceC1);
	applyColor("vis.masked."+obj+".chara.body.necklace.c2",NecklaceC2);
	//"Nose Ring",
	_root.vis.masked[obj].chara.head.nosering.gotoAndStop("f"+_root["Nose Ring"]);
	applyColor("vis.masked."+obj+".chara.head.nosering.c1",_root["Nose Ring"]);
	//"Belly Ring",
	_root.vis.masked[obj].chara.body.bellyring.gotoAndStop("f"+_root["Belly Ring"]);
	applyColor("vis.masked."+obj+".chara.body.bellyring.c1",_root["Belly Ring"]);
	//"Mount",
	if(_global.showMount==true&&_root["Mount"]=="0")
	{
		_root["Mount"]=0;
		_root["MountC1"]="884400";
		_root["MountC2"]="D5BF00";
		_root["MountC3"]="0";
		
		//trace("auto added wand");
	}
	_root.vis.masked[obj].chara.broom.gotoAndStop("f"+Mount);
	applyColor("vis.masked."+obj+".chara.broom.c1",_root["MountC1"]);
	applyColor("vis.masked."+obj+".chara.broom.c2",_root["MountC2"]);
	_root.vis.masked[obj].chara.broom.c3._alpha=Number(_root["MountC3"]);
	   
	  
	  
	//"Pet",
	// figure this out later too
	//"Cape",
	_root.vis.masked[obj].chara.body.cape.gotoAndStop("f"+Cape);
	applyColor("vis.masked."+obj+".chara.body.cape.c1",CapeC1);
	applyColor("vis.masked."+obj+".chara.body.cape.c2",CapeC2);
	//"Shoulders",
	_root.vis.masked[obj].chara.body.shoulders.gotoAndStop("f"+Shoulders);
	applyColor("vis.masked."+obj+".chara.body.shoulders.c1",ShouldersC1);
	applyColor("vis.masked."+obj+".chara.body.shoulders.c2",ShouldersC2);
	//"Gloves");
	//trace("going to gloves: "+Gloves+" "+_root.vis.masked[obj].chara.hand2.gloves._x);
	_root.vis.masked[obj].chara.hand1.gloves.gotoAndStop("f"+Gloves);
	_root.vis.masked[obj].chara.hand2.gloves.gotoAndStop("f"+Gloves);
	applyColor("vis.masked."+obj+".chara.hand1.gloves.c1",GlovesC1);
	applyColor("vis.masked."+obj+".chara.hand2.gloves.c1",GlovesC1);
	
	
	
	// SKIN COLORS
	_root.vis.masked[obj].chara.head.face.head.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.head.face.ears.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.head.face.eyebrows.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.hand1.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.hand2.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.foot1.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.foot2.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.head.nose.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.body.cs.gotoAndStop("f"+SkinColor);
	_root.vis.masked[obj].chara.head.face.shape.cs.gotoAndStop("f"+SkinColor);

	_root.vis.masked[obj].chara.broom.gotoAndStop("f"+Mount);
	
	_root.vis.masked[obj].chara.head.mouth.gotoAndStop("normal");
	
	_root.vis.masked[obj].chara.body.pants.gotoAndStop("f"+Pants);
	
	_root.vis.masked[obj].chara.foot1.gotoAndStop("f"+Shoes);
	_root.vis.masked[obj].chara.foot2.gotoAndStop("f"+Shoes);
	
	// hagrid
	if(Shirt==6) _root.vis.masked[obj].chara.head._y-=3;
	
	if(alias==obj)
	{
		_root.lockers2.broom.gotoAndStop("f"+Mount);
		_root.lockers2.broom._alpha=100;
	}
	
	if(_root.vis.masked[obj].inMatch!=true) 
	{
		_root.vis.masked[obj].chara.broom._alpha=0;
		
		if(_root.vis.masked[obj].pos=="standing")
		{
			//_root.vis.masked[obj].chara.hand2._x=3.85;
			//_root.vis.masked[obj].chara.hand2._y=6.9;
		}
	}
	else 
	{
		_root.lockers2.broom._alpha=0;
		_root.vis.masked[obj].chara.broom.gotoAndStop("f"+Broom);
	}
	
	if(_root.quaffle.holder==obj) _root.vis.masked[obj].chara.hand1.quaffle._alpha=100;
}






//ASSIGN COLOR TO within parents parents item
function applyColor(obj,color)
{
	var splited=obj.split(".");
	
	if(splited[10]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]][splited[6]][splited[7]][splited[8]][splited[9]][splited[10]]);
	else if(splited[9]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]][splited[6]][splited[7]][splited[8]][splited[9]]);
	else if(splited[8]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]][splited[6]][splited[7]][splited[8]]);
	else if(splited[7]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]][splited[6]][splited[7]]);
	else if(splited[6]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]][splited[6]]);
	else if(splited[5]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]][splited[5]]);
	else if(splited[4]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]][splited[4]]);
	else if(splited[3]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]][splited[3]]);
	else if(splited[2]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]][splited[2]]);
	else if(splited[1]!=undefined) var colorSymbol = new Color(_root[splited[0]][splited[1]]);
	else if(splited[0]!=undefined) var colorSymbol = new Color(_root[splited[0]]);
	
	colorSymbol.setRGB("0x"+color);
}


function  switchPosition(obj,position)
{
	trace("EVENT HERE: "+obj+" is now in pos: "+position);
	
	_root[obj].pos=position;
	_root[obj].gotoAndStop(position);
	playerAppearanceInitiate(obj,_root[obj].appearance);
}

function switchPositionMasked(obj,position)
{
	//trace(obj+" is now in pos: "+position);
	
	_root.vis.masked[obj].pos=position;
	_root.vis.masked[obj].gotoAndStop(position);
	playerAppearanceInitiateMasked(obj,_root.vis.masked[obj].appearance);
}

function setFacing(obj,dir)
{
	if(_root[obj].faceDir==undefined) _root[obj].faceDir=1;
	
	if(dir<0&&_root[obj].faceDir>0||dir>0&&_root[obj].faceDir<0)
	{
		_root[obj]._xscale*=-1;
		_root[obj].faceDir*=-1;
	}
}

function setPosition(obj,position)
{
	if(_root[obj].pos!=position) switchPosition(obj,position);
}



function randomAppearance()
{
	appearancestr="";
	var iMax=appearanceTemplate.length;
	for(var i=0;i<iMax;i++)
	{
		if(appearanceTemplate[i]=="SkinColor"||appearanceTemplate[i]=="Accessories"||appearanceTemplate[i]=="Shirt"||appearanceTemplate[i]=="Widgets") var max=0;
		else var max=(_root.CC[appearanceTemplate[i]].length-1);
		
		
		if(appearanceTemplate[i]=="Facial Hair") addThis="0";
		else if(appearanceTemplate[i]=="Freckles") addThis="0";
		else if(appearanceTemplate[i]=="Scars") addThis="0";
		else if(appearanceTemplate[i]=="Face") addThis="1";
		else if(appearanceTemplate[i]=="Eyes") addThis="3";
		else if(_root.CC[appearanceTemplate[i]]==undefined) 
		{
			if(appearanceTemplate[i]=="Robes") addThis="1[c]333333";
			else if(appearanceTemplate[i]=="Shoes") addThis="1[c]333333";
			else if(appearanceTemplate[i]=="Scarf") 
			{
				if(tempTeam=="Hufflepuff") addThis="1[c]FFFF1A[c]000000";
				if(tempTeam=="Ravenclaw") addThis="1[c]5E1AFF[c]8C8B1E";
				if(tempTeam=="Slytherin") addThis="1[c]29FF11[c]E4E3B4";
				if(tempTeam=="Gryffindor") addThis="1[c]FF1A1A[c]FFEE5E";
			}
			else addThis=0;
		}
		else
		{
			rani=ran("num",0,max);
			addThis=_root.CC[appearanceTemplate[i]][rani];
		}
		
		//trace("for "+appearanceTemplate[i]+" i chose "+addThis);
		
		appearancestr+=addThis+",";
		
		if(appearanceTemplate[i]=="teamName")
		{
			var tempTeam=addThis;
			teamNameG=addThis;
		}
	}
	//trace("made appearance randomly: "+appearancestr);
	
	//appearancestr="3,FFC744,Slytherin,AAFF2B,7B7B7B,DD0000,3,5,1,1,";
	
	return appearancestr;
}


// RANDOM LETTER 
function ran(type,range1,range2)
{
	number=Math.round((range2-range1)*Math.random())+range1;
	
	if(type.toLowerCase()=="lc") letter=new Array("-","a","b","c","d","e","f","g","h","i","j","k","l","m","n","o","p","q","r","s","t","u","v","w","x","y","z");
	if(type.toLowerCase()=="hex1dig") letter=new Array("-","1","2","3","4","5","","6","7","8","9","0","A","B","C","D","E","F");
	if(type.toLowerCase()=="skin") letter=new Array("-","FE9954","FFE3C5","BB836C","FFE99F","FFCE6C","FFFCCB","FFA539","FFC483");
	if(type.toLowerCase()=="number") return number
	if(type.toLowerCase()=="hexbright") letter=new Array("FF0000","00FF00","0000FF","00FFFF","FF00FF","FFFFFF");
	if(type.toLowerCase()=="num") return number;
	if(type.toLowerCase()=="nonint") return ((range2-range1)*Math.random())+range1;
	if(type.toLowerCase()=="hex6dig") return ran("hex1dig",1,16)+ran("hex1dig",1,16)+ran("hex1dig",1,16)+ran("hex1dig",1,16)+ran("hex1dig",1,16)+ran("hex1dig",1,16);
	if(type.toLowerCase()=="hair") letter=new Array("-","FF00FF","FFFF00","FFFFCC","996600","666666","CC9900","EEEEEE","CC6600");
	if(type.toLowerCase()=="bspot") letter=new Array("-","t1h2","t2h2","centerPitch","quaffle","centerPitch");
	if(type.toLowerCase()=="a") letter=new Array("8,74511D,Gryffindor,FF91EA,2B40FF,0099FF,1,2,2,0,2,1,0,0,0,1[c]A20000[c]2F2F2F[c],0,0,1[c]333333,1[c]A20000[c][c],0,1[c][c][c],0,0,0,1[c]FF0909[c]2F2F2F[c],0,0,0,3[c]A20000[c][c],0,0,0,1[c]A20000[c][c],","5,D5D5D5,Ravenclaw,916422,FFFFFF,000000,6,1,0,0,1,1,0,0,1,1[c]333333,0,0,1[c]333333,0,0,0,0,0,0,1[c]B300FF[c]0000BB,0,0,0,0,0,0,0,0,","10,74511D,Golden_Eagle,FFBF2B,000000,24B300,2,2,0,0,1,1,0,0,0,1[c]333333,0,0,1[c]333333,0,0,0,1[c]996600,0,0,1[c]FFBF2B[c]000000,0,0,0,3[c]2F2F2F[c][c],0,0,0,0","8,74511D,Olympians,AAFF2B,FFBF2B,0099FF,2,2,0,0,1,1,0,0,0,1[c]333333,0,0,1[c]333333,0,0,0,0,0,0,1[c]AAFF2B[c]FFBF2B,0,0,0,3[c]00A200[c][c],0,0,0,1[c]00A200[c][c]");
	
	return letter[number];
}




function dragonTail(obj)
{
	// move all tail sections away from seg1
	for(var i=2;i<=_root[obj].segAmount;i++)
	{
		_root[obj]["seg"+i]._x-=_root[obj].vX;
		_root[obj]["seg"+i]._y+=_root[obj].vY;
	}
	
	//pull the segs closer in
	for(var i=2;i<=_root[obj].segAmount;i++)
	{
		if(Math.pow(Math.pow(_root[obj]["seg"+i]._x-_root[obj]["seg"+(i-1)]._x,2)+Math.pow(_root[obj]["seg"+i]._y-_root[obj]["seg"+(i-1)]._y,2),.5)>_root[obj].segDist)
		{
			angle=Math.atan2(_root[obj]["seg"+i]._y-_root[obj]["seg"+(i-1)]._y,_root[obj]["seg"+i]._x-_root[obj]["seg"+(i-1)]._x);
			
			_root[obj]["seg"+i]._rotation=radConstant*angle+180;
			
			_root[obj]["seg"+i]._x=Math.cos(angle)*_root[obj].segDist+_root[obj]["seg"+(i-1)]._x;
			_root[obj]["seg"+i]._y=Math.sin(angle)*_root[obj].segDist+_root[obj]["seg"+(i-1)]._y;
		}
	}
	
	angle=Math.atan2(-_root[obj].vY,_root[obj].vX);
	_root[obj].seg1._rotation=radConstant*angle;
}




function minorTint(myMovie,type)
{
	myMovie.tinted=type;
	
	if(type=="norm")
	{
		myColor = new Color(myMovie); 
		myColorTransform = new Object(); 
		myColorTransform = { ra: '100', rb: '0', ga: '100', gb: '0', ba: '100', bb: '0'}; 
		myColor.setTransform(myColorTransform);
	}
	else if(type=="red")
	{
		myColor = new Color(myMovie); 
		myColorTransform = new Object(); 
		myColorTransform = { ra: '100', rb: '244', ga: '100', gb: '0', ba: '100', bb: '0'}; 
		myColor.setTransform(myColorTransform);
	}
	else if(type=="blue")
	{
		myColor = new Color(myMovie); 
		myColorTransform = new Object(); 
		myColorTransform = { ra: '100', rb: '0', ga: '100', gb: '0', ba: '100', bb: '244'}; 
		myColor.setTransform(myColorTransform);
	}
	else if(type=="yellow")
	{
		myColor = new Color(myMovie); 
		myColorTransform = new Object(); 
		myColorTransform = { ra: '100', rb: '122', ga: '100', gb: '122', ba: '100', bb: '0'}; 
		myColor.setTransform(myColorTransform);
	}
	else if(type=="orange")
	{
		myColor = new Color(myMovie); 
		myColorTransform = new Object(); 
		myColorTransform = { ra: '50', rb: '244', ga: '40', gb: '112', ba: '12', bb: '90'}; 
		myColor.setTransform(myColorTransform);
	}
}

