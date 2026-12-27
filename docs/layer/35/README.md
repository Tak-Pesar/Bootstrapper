[Overview](../../README.md) / [Layers](../../layers.md) / Layer 35

# Layer 35

Compared with layer 34

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/35.json)
* Files : `35.json`
* Previous : [Layer 34](../../layer/34/README.md)
* Next : [Layer 36](../../layer/36/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/35/](https://tl.liveproto.dev/layer/35/)

Layer 35 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `~1`

### Changed 1

```diff
- webPage#a31ea0b5 flags:# id:long url:string display_url:string type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string = WebPage;
+ webPage#ca820ed7 flags:# id:long url:string display_url:string type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document = WebPage;
```

[`webPage`](../../constructor/webPage/README.md)
