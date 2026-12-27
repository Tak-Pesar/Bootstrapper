[Overview](../../README.md) / [Layers](../../layers.md) / Layer 146

# Layer 146

Compared with layer 145

* Date : 2022-09-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/2523d6e8d80491d578c001decf2735d73e2d23ed/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 145](../../layer/145/README.md)
* Next : [Layer 147](../../layer/147/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/146/](https://tl.liveproto.dev/layer/146/)

## Methods `+1`

### Added 1

```diff
+ messages.getExtendedMedia#84f80814 peer:InputPeer id:Vector<int> = Updates;
```

[`messages.getExtendedMedia`](../../method/messages.getExtendedMedia/README.md)

## Constructors `+3 ~2`

### Added 3

```diff
+ messageExtendedMedia#ee479c64 media:MessageMedia = MessageExtendedMedia;
+ messageExtendedMediaPreview#ad628cc8 flags:# w:flags.0?int h:flags.0?int thumb:flags.1?PhotoSize video_duration:flags.2?int = MessageExtendedMedia;
+ updateMessageExtendedMedia#5a73a98c peer:Peer msg_id:int extended_media:MessageExtendedMedia = Update;
```

[`messageExtendedMedia`](../../constructor/messageExtendedMedia/README.md) , [`messageExtendedMediaPreview`](../../constructor/messageExtendedMediaPreview/README.md) , [`updateMessageExtendedMedia`](../../constructor/updateMessageExtendedMedia/README.md)

### Changed 2

```diff
- inputMediaInvoice#d9799874 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON start_param:flags.1?string = InputMedia;
+ inputMediaInvoice#8eb5a6d5 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
- messageMediaInvoice#84551347 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string = MessageMedia;
+ messageMediaInvoice#f6a548d3 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string extended_media:flags.4?MessageExtendedMedia = MessageMedia;
```

[`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md)

## Types `+1`

### Added 1

[`MessageExtendedMedia`](../../type/MessageExtendedMedia/README.md)
