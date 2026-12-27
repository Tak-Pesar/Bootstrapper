[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStickeredMedia

# InputStickeredMedia

Represents a media with attached stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStickeredMedia/](https://tl.liveproto.dev/type/InputStickeredMedia/)
* Telegram docs : [core.telegram.org/type/InputStickeredMedia](https://core.telegram.org/type/InputStickeredMedia)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStickeredMediaPhoto`](../../constructor/inputStickeredMediaPhoto/README.md) | `#4a992157` | A photo with stickers attached |
| [`inputStickeredMediaDocument`](../../constructor/inputStickeredMediaDocument/README.md) | `#0438865b` | A document with stickers attached |

## Signature

```tl
inputStickeredMediaPhoto#4a992157 id:InputPhoto = InputStickeredMedia;
inputStickeredMediaDocument#438865b id:InputDocument = InputStickeredMedia;
```

## Used by

### Accepted by 1

[`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Added
