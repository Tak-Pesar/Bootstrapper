[Overview](../../README.md) / [Layers](../../layers.md) / Layer 16

# Layer 16

Compared with layer 15

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/16.json)
* Files : `16.json`
* Previous : [Layer 15](../../layer/15/README.md)
* Next : [Layer 17](../../layer/17/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/16/](https://tl.liveproto.dev/layer/16/)

Layer 16 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+1 -1`

### Added 1

```diff
+ invokeWithLayer16#cf5f0987 {X:Type} query:!X = X;
```

### Removed 1

```diff
- invokeWithLayer15#b4418b64 {X:Type} query:!X = X;
```

## Constructors `+1`

### Added 1

```diff
+ auth.sentAppCode#e325edcf phone_registered:Bool phone_code_hash:string send_call_timeout:int is_password:Bool = auth.SentCode;
```
