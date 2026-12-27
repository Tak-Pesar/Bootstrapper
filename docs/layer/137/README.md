[Overview](../../README.md) / [Layers](../../layers.md) / Layer 137

# Layer 137

Compared with layer 136

* Date : 2022-01-14
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/718ba2d0e379ed065e5c5bc32e2e2048da4c953c/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 136](../../layer/136/README.md)
* Next : [Layer 138](../../layer/138/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/137/](https://tl.liveproto.dev/layer/137/)

## Constructors `~1`

### Changed 1

```diff
- availableReaction#21d7c4b flags:# inactive:flags.0?true reaction:string title:string static_icon:Document appear_animation:Document select_animation:Document activate_animation:Document effect_animation:Document = AvailableReaction;
+ availableReaction#c077ec01 flags:# inactive:flags.0?true reaction:string title:string static_icon:Document appear_animation:Document select_animation:Document activate_animation:Document effect_animation:Document around_animation:flags.1?Document center_icon:flags.1?Document = AvailableReaction;
```

[`availableReaction`](../../constructor/availableReaction/README.md)
