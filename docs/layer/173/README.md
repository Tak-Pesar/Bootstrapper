[Overview](../../README.md) / [Layers](../../layers.md) / Layer 173

# Layer 173

Compared with layer 172

* Date : 2024-02-01
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c06699e8e76e45f8d8bb4ee8b2114391e3852688/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 172](../../layer/172/README.md)
* Next : [Layer 174](../../layer/174/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/173/](https://tl.liveproto.dev/layer/173/)

## Methods `~2`

### Changed 2

```diff
- auth.signUp#80eee427 phone_number:string phone_code_hash:string first_name:string last_name:string = auth.Authorization;
+ auth.signUp#aac7b717 flags:# no_joined_notifications:flags.0?true phone_number:string phone_code_hash:string first_name:string last_name:string = auth.Authorization;
- messages.getSavedReactionTags#761ddacf hash:long = messages.SavedReactionTags;
+ messages.getSavedReactionTags#3637e05b flags:# peer:flags.0?InputPeer hash:long = messages.SavedReactionTags;
```

[`auth.signUp`](../../method/auth.signUp/README.md) , [`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md)
