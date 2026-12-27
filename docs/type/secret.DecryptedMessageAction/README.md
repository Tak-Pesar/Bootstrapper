[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / DecryptedMessageAction

# secret.DecryptedMessageAction

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.DecryptedMessageAction/](https://tl.liveproto.dev/type/secret.DecryptedMessageAction/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.decryptedMessageActionSetMessageTTL`](../../constructor/secret.decryptedMessageActionSetMessageTTL/README.md) | `#a1733aec` |  |
| [`secret.decryptedMessageActionReadMessages`](../../constructor/secret.decryptedMessageActionReadMessages/README.md) | `#0c4f40be` |  |
| [`secret.decryptedMessageActionDeleteMessages`](../../constructor/secret.decryptedMessageActionDeleteMessages/README.md) | `#65614304` |  |
| [`secret.decryptedMessageActionScreenshotMessages`](../../constructor/secret.decryptedMessageActionScreenshotMessages/README.md) | `#8ac1f475` |  |
| [`secret.decryptedMessageActionFlushHistory`](../../constructor/secret.decryptedMessageActionFlushHistory/README.md) | `#6719e45c` |  |
| [`secret.decryptedMessageActionResend`](../../constructor/secret.decryptedMessageActionResend/README.md) | `#511110b0` |  |
| [`secret.decryptedMessageActionNotifyLayer`](../../constructor/secret.decryptedMessageActionNotifyLayer/README.md) | `#f3048883` |  |
| [`secret.decryptedMessageActionTyping`](../../constructor/secret.decryptedMessageActionTyping/README.md) | `#ccb27641` |  |
| [`secret.decryptedMessageActionRequestKey`](../../constructor/secret.decryptedMessageActionRequestKey/README.md) | `#f3c9611b` |  |
| [`secret.decryptedMessageActionAcceptKey`](../../constructor/secret.decryptedMessageActionAcceptKey/README.md) | `#6fe1735b` |  |
| [`secret.decryptedMessageActionAbortKey`](../../constructor/secret.decryptedMessageActionAbortKey/README.md) | `#dd05ec6b` |  |
| [`secret.decryptedMessageActionCommitKey`](../../constructor/secret.decryptedMessageActionCommitKey/README.md) | `#ec2e0b9b` |  |
| [`secret.decryptedMessageActionNoop`](../../constructor/secret.decryptedMessageActionNoop/README.md) | `#a82fdd63` |  |

## Signature

```tl
secret.decryptedMessageActionSetMessageTTL#a1733aec ttl_seconds:int = secret.DecryptedMessageAction;
secret.decryptedMessageActionReadMessages#c4f40be random_ids:Vector<long> = secret.DecryptedMessageAction;
secret.decryptedMessageActionDeleteMessages#65614304 random_ids:Vector<long> = secret.DecryptedMessageAction;
secret.decryptedMessageActionScreenshotMessages#8ac1f475 random_ids:Vector<long> = secret.DecryptedMessageAction;
secret.decryptedMessageActionFlushHistory#6719e45c = secret.DecryptedMessageAction;
secret.decryptedMessageActionResend#511110b0 start_seq_no:int end_seq_no:int = secret.DecryptedMessageAction;
secret.decryptedMessageActionNotifyLayer#f3048883 layer:int = secret.DecryptedMessageAction;
secret.decryptedMessageActionTyping#ccb27641 action:SendMessageAction = secret.DecryptedMessageAction;
secret.decryptedMessageActionRequestKey#f3c9611b exchange_id:long g_a:bytes = secret.DecryptedMessageAction;
secret.decryptedMessageActionAcceptKey#6fe1735b exchange_id:long g_b:bytes key_fingerprint:long = secret.DecryptedMessageAction;
secret.decryptedMessageActionAbortKey#dd05ec6b exchange_id:long = secret.DecryptedMessageAction;
secret.decryptedMessageActionCommitKey#ec2e0b9b exchange_id:long key_fingerprint:long = secret.DecryptedMessageAction;
secret.decryptedMessageActionNoop#a82fdd63 = secret.DecryptedMessageAction;
```

## Used by

### Contained in 1

[`secret.decryptedMessageService`](../../constructor/secret.decryptedMessageService/README.md)
