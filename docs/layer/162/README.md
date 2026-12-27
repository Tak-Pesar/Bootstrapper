[Overview](../../README.md) / [Layers](../../layers.md) / Layer 162

# Layer 162

Compared with layer 161

* Date : 2023-09-04
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8255de1ba80ef9d25012e7446e014ed237169f11/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 161](../../layer/161/README.md)
* Next : [Layer 163](../../layer/163/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/162/](https://tl.liveproto.dev/layer/162/)

## Methods `+4`

### Added 4

```diff
+ bots.allowSendMessage#f132e3ef bot:InputUser = Updates;
+ bots.canSendMessage#1359f4e6 bot:InputUser = Bool;
+ bots.invokeWebViewCustomMethod#87fc5e7 bot:InputUser custom_method:string params:DataJSON = DataJSON;
+ stories.canSendStory#b100d45d = Bool;
```

[`bots.allowSendMessage`](../../method/bots.allowSendMessage/README.md) , [`bots.canSendMessage`](../../method/bots.canSendMessage/README.md) , [`bots.invokeWebViewCustomMethod`](../../method/bots.invokeWebViewCustomMethod/README.md) , [`stories.canSendStory`](../../method/stories.canSendStory/README.md)

## Constructors `~3`

### Changed 3

```diff
- chatInvite#300c44c1 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> = ChatInvite;
+ chatInvite#300c44c1 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true verified:flags.7?true scam:flags.8?true fake:flags.9?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> = ChatInvite;
- messageActionBotAllowed#c516d679 flags:# attach_menu:flags.1?true domain:flags.0?string app:flags.2?BotApp = MessageAction;
+ messageActionBotAllowed#c516d679 flags:# attach_menu:flags.1?true from_request:flags.3?true domain:flags.0?string app:flags.2?BotApp = MessageAction;
- storyViews#c64c0b97 flags:# views_count:int reactions_count:int recent_viewers:flags.0?Vector<long> = StoryViews;
+ storyViews#c64c0b97 flags:# has_viewers:flags.1?true views_count:int reactions_count:int recent_viewers:flags.0?Vector<long> = StoryViews;
```

[`chatInvite`](../../constructor/chatInvite/README.md) , [`messageActionBotAllowed`](../../constructor/messageActionBotAllowed/README.md) , [`storyViews`](../../constructor/storyViews/README.md)
