[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputSingleMedia

# InputSingleMedia

A single media in an album or grouped media sent with [messages.sendMultiMedia](../../method/messages.sendMultiMedia/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputSingleMedia/](https://tl.liveproto.dev/type/InputSingleMedia/)
* Telegram docs : [core.telegram.org/type/InputSingleMedia](https://core.telegram.org/type/InputSingleMedia)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputSingleMedia`](../../constructor/inputSingleMedia/README.md) | `#1cc6e91f` | A single media in an album or grouped media sent with messages.sendMultiMedia |

## Signature

```tl
inputSingleMedia#1cc6e91f flags:# media:InputMedia random_id:long message:string entities:flags.0?Vector<MessageEntity> = InputSingleMedia;
```

## Used by

### Accepted by 1

[`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md)

## Layer history

* [Layer 73](../../layer/73/README.md) : Added
