[Overview](../../README.md) / [Layers](../../layers.md) / Layer 86

# Layer 86

Compared with layer 85

* Date : 2018-08-20
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/839885910ca627663329ad3a1737564c787821ec/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 85](../../layer/85/README.md)
* Next : [Layer 87](../../layer/87/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/86/](https://tl.liveproto.dev/layer/86/)

## Constructors `~2`

### Changed 2

```diff
- document#ca84c039 id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumb:PhotoSize dc_id:int version:int attributes:Vector<DocumentAttribute> = Document;
+ document#59534e4c id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = Document;
- inputDocumentFileLocation#a9b915b0 id:long access_hash:long version:int file_reference:bytes = InputFileLocation;
+ inputDocumentFileLocation#196683d9 id:long access_hash:long file_reference:bytes = InputFileLocation;
```

[`document`](../../constructor/document/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md)
