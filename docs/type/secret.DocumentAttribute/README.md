[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / DocumentAttribute

# secret.DocumentAttribute

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.DocumentAttribute/](https://tl.liveproto.dev/type/secret.DocumentAttribute/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.documentAttributeImageSize`](../../constructor/secret.documentAttributeImageSize/README.md) | `#6c37c15c` |  |
| [`secret.documentAttributeAnimated`](../../constructor/secret.documentAttributeAnimated/README.md) | `#11b58939` |  |
| [`secret.documentAttributeSticker`](../../constructor/secret.documentAttributeSticker/README.md) | `#3a556302` |  |
| [`secret.documentAttributeVideo`](../../constructor/secret.documentAttributeVideo/README.md) | `#0ef02ce6` |  |
| [`secret.documentAttributeAudio`](../../constructor/secret.documentAttributeAudio/README.md) | `#9852f9c6` |  |
| [`secret.documentAttributeFilename`](../../constructor/secret.documentAttributeFilename/README.md) | `#15590068` |  |

## Signature

```tl
secret.documentAttributeImageSize#6c37c15c w:int h:int = secret.DocumentAttribute;
secret.documentAttributeAnimated#11b58939 = secret.DocumentAttribute;
secret.documentAttributeSticker#3a556302 alt:string stickerset:InputStickerSet = secret.DocumentAttribute;
secret.documentAttributeVideo#ef02ce6 flags:# round_message:flags.0?true duration:int w:int h:int = secret.DocumentAttribute;
secret.documentAttributeAudio#9852f9c6 flags:# voice:flags.10?true duration:int title:flags.0?string performer:flags.1?string waveform:flags.2?bytes = secret.DocumentAttribute;
secret.documentAttributeFilename#15590068 file_name:string = secret.DocumentAttribute;
```

## Used by

### Contained in 2

[`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md)
