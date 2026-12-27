[Overview](../../README.md) / [Layers](../../layers.md) / Layer 79

# Layer 79

Compared with layer 78

* Date : 2018-05-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/734c41087901b974a130c1f053251bb7ae908666/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 78](../../layer/78/README.md)
* Next : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/79/](https://tl.liveproto.dev/layer/79/)

## Methods `~4 -1`

### Changed 4

```diff
- help.getTermsOfService#350170f3 = help.TermsOfService;
+ help.getTermsOfService#8e59b7e7 country_iso2:string = help.TermsOfService;
- messages.editInlineBotMessage#b0e08243 flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true id:InputBotInlineMessageID message:flags.11?string reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Bool;
+ messages.editInlineBotMessage#adc3e828 flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true id:InputBotInlineMessageID message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Bool;
- messages.editMessage#5d1b8dd flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true peer:InputPeer id:int message:flags.11?string reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Updates;
+ messages.editMessage#c000e4c8 flags:# no_webpage:flags.1?true stop_geo_live:flags.12?true peer:InputPeer id:int message:flags.11?string media:flags.14?InputMedia reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> geo_point:flags.13?InputGeoPoint = Updates;
- messages.getStickers#85cb5182 flags:# exclude_featured:flags.0?true emoticon:string hash:string = messages.Stickers;
+ messages.getStickers#43d4f2c emoticon:string hash:int = messages.Stickers;
```

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

### Removed 1

```diff
- auth.checkPhone#6fe51dfb phone_number:string = auth.CheckedPhone;
```

## Constructors `+2 ~5 -6`

### Added 2

```diff
+ inputWebFileGeoMessageLocation#553f32eb peer:InputPeer msg_id:int w:int h:int zoom:int scale:int = InputWebFileLocation;
+ inputWebFileGeoPointLocation#66275a62 geo_point:InputGeoPoint w:int h:int zoom:int scale:int = InputWebFileLocation;
```

[`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md)

### Changed 5

```diff
- botInlineMessageMediaVenue#4366232e flags:# geo:GeoPoint title:string address:string provider:string venue_id:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaVenue#8a86659c flags:# geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- inputBotInlineMessageMediaVenue#aaafadc8 flags:# geo_point:InputGeoPoint title:string address:string provider:string venue_id:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaVenue#417bbf11 flags:# geo_point:InputGeoPoint title:string address:string provider:string venue_id:string venue_type:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- inputPeerNotifySettings#38935eb2 flags:# show_previews:flags.0?true silent:flags.1?true mute_until:int sound:string = InputPeerNotifySettings;
+ inputPeerNotifySettings#9c3d198e flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?string = InputPeerNotifySettings;
- messages.stickers#8a8ecd32 hash:string stickers:Vector<Document> = messages.Stickers;
+ messages.stickers#e4599bbd hash:int stickers:Vector<Document> = messages.Stickers;
- peerNotifySettings#9acda4c0 flags:# show_previews:flags.0?true silent:flags.1?true mute_until:int sound:string = PeerNotifySettings;
+ peerNotifySettings#af509d20 flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?string = PeerNotifySettings;
```

[`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md)

### Removed 6

```diff
- inputNotifyAll#a429b886 = InputNotifyPeer;
- inputPeerNotifyEventsAll#e86a2c74 = InputPeerNotifyEvents;
- inputPeerNotifyEventsEmpty#f03064d8 = InputPeerNotifyEvents;
- notifyAll#74d07c60 = NotifyPeer;
- peerNotifyEventsAll#6d1ded88 = PeerNotifyEvents;
- peerNotifyEventsEmpty#add53cb3 = PeerNotifyEvents;
```

## Types `-2`

### Removed 2

`InputPeerNotifyEvents` , `PeerNotifyEvents`
