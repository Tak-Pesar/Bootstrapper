[Overview](../../README.md) / [Layers](../../layers.md) / Layer 30

# Layer 30

Compared with layer 29

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/30.json)
* Files : `30.json`
* Previous : [Layer 29](../../layer/29/README.md)
* Next : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/30/](https://tl.liveproto.dev/layer/30/)

Layer 30 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `~1`

### Changed 1

```diff
- dcOption#2ec2a43c id:int hostname:string ip_address:string port:int = DcOption;
+ dcOption#5d8c6cc flags:# ipv6:flags.0?true media_only:flags.1?true id:int ip_address:string port:int = DcOption;
```

[`dcOption`](../../constructor/dcOption/README.md)
