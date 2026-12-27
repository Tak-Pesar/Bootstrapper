[Overview](../../README.md) / [Layers](../../layers.md) / Layer 23

# Layer 23

Compared with layer 22

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/23.json)
* Files : `23.json`
* Previous : [Layer 22](../../layer/22/README.md)
* Next : [Layer 24](../../layer/24/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/23/](https://tl.liveproto.dev/layer/23/)

Layer 23 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `+1 ~1`

### Added 1

```diff
+ disabledFeature#ae636f24 feature:string description:string = DisabledFeature;
```

### Changed 1

```diff
- config#2e54dd74 date:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int = Config;
+ config#7dae33e0 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_big_size:int chat_size_max:int broadcast_size_max:int disabled_features:Vector<DisabledFeature> = Config;
```

[`config`](../../constructor/config/README.md)

## Types `+1`

### Added 1

`DisabledFeature`
